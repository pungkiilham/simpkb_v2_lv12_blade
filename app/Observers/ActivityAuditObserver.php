<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Support\ActivityText;
use Illuminate\Database\Eloquent\Model;

/**
 * Audit log model (Kendaraan/Pendaftaran/Pengujian/Queue) dengan teks yang
 * mudah dibaca user (25 Des 2026): referensi kendaraan -> "Nopol (No. Uji X)",
 * field -> label sesuai form, perubahan -> nilai lama → baru. Detail di
 * ActivityText.
 */
class ActivityAuditObserver
{
    public function created(Model $model): void
    {
        ActivityLog::catat(
            'Tambah ' . ActivityText::modelLabel($model),
            ActivityText::buildCreated($model)
        );
    }

    public function updated(Model $model): void
    {
        $keterangan = ActivityText::buildUpdated($model);

        if ($keterangan === null) {
            return; // hanya updated_at — tidak relevan
        }

        ActivityLog::catat(
            'Ubah ' . ActivityText::modelLabel($model),
            $keterangan
        );
    }

    public function deleted(Model $model): void
    {
        ActivityLog::catat(
            'Hapus ' . ActivityText::modelLabel($model),
            ActivityText::buildDeleted($model)
        );
    }
}
