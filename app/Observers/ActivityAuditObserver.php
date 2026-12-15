<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class ActivityAuditObserver
{
    public function created(Model $model): void
    {
        $modelName = class_basename($model);
        $aksi = 'Tambah ' . $modelName;
        $keterangan = sprintf('%s baru dibuat (id: %s).', $modelName, (string) $model->getKey());

        ActivityLog::catat($aksi, $keterangan);
    }

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();

        // Abaikan perubahan timestamp otomatis agar log lebih relevan.
        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $changedFields = implode(', ', array_keys($changes));
        $modelName = class_basename($model);
        $aksi = 'Ubah ' . $modelName;
        $keterangan = sprintf(
            '%s diubah (id: %s). Field berubah: %s.',
            $modelName,
            (string) $model->getKey(),
            $changedFields
        );

        ActivityLog::catat($aksi, $keterangan);
    }

    public function deleted(Model $model): void
    {
        $modelName = class_basename($model);
        $aksi = 'Hapus ' . $modelName;
        $keterangan = sprintf('%s dihapus (id: %s).', $modelName, (string) $model->getKey());

        ActivityLog::catat($aksi, $keterangan);
    }
}
