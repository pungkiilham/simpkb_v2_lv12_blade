<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Lampiran memo (majemuk — migrasi 130200). File di disk 'local' (PRIVATE);
 * purge otomatis 3 bulan setelah due date memo men-set dihapus_pada (baris
 * file tetap = jejak audit).
 */
class MemoFile extends Model
{
    protected $fillable = ['memo_id', 'path', 'nama', 'size', 'dihapus_pada'];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'dihapus_pada' => 'datetime',
        ];
    }

    public function memo()
    {
        return $this->belongsTo(Memo::class);
    }

    /** Masih bisa diunduh (belum di-purge + file fisik ada)? */
    public function getAktifAttribute(): bool
    {
        return empty($this->dihapus_pada)
            && !empty($this->path)
            && Storage::disk('local')->exists($this->path);
    }

    public function getSizeLabelAttribute(): string
    {
        return $this->size ? round($this->size / 1024) . ' KB' : '-';
    }
}
