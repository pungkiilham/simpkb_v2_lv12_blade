<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Support\ActivityText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

/**
 * Audit log model (Kendaraan/Pendaftaran/Pengujian/Queue) dengan teks yang
 * mudah dibaca user (25 Des 2026): referensi kendaraan -> "Nopol (No. Uji X)",
 * field -> label sesuai form, perubahan -> nilai lama → baru. Detail di
 * ActivityText.
 *
 * 28 Des 2026: seluruh method dibungkus try/catch — kegagalan audit log
 * (mis. "Array to string conversion" pada cast array) TIDAK BOLEH menggagalkan
 * operasi bisnis (insiden: approval pengujian 500 karena log change array).
 */
class ActivityAuditObserver
{
    public function created(Model $model): void
    {
        try {
            ActivityLog::catat(
                'Tambah ' . ActivityText::modelLabel($model),
                ActivityText::buildCreated($model)
            );
        } catch (\Throwable $e) {
            Log::warning('ActivityAuditObserver::created gagal: ' . $e->getMessage());
        }
    }

    public function updated(Model $model): void
    {
        try {
            $keterangan = ActivityText::buildUpdated($model);

            if ($keterangan === null) {
                return; // hanya updated_at — tidak relevan
            }

            ActivityLog::catat(
                'Ubah ' . ActivityText::modelLabel($model),
                $keterangan
            );
        } catch (\Throwable $e) {
            Log::warning('ActivityAuditObserver::updated gagal: ' . $e->getMessage());
        }
    }

    public function deleted(Model $model): void
    {
        try {
            ActivityLog::catat(
                'Hapus ' . ActivityText::modelLabel($model),
                ActivityText::buildDeleted($model)
            );
        } catch (\Throwable $e) {
            Log::warning('ActivityAuditObserver::deleted gagal: ' . $e->getMessage());
        }
    }
}