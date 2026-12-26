<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Memo Internal (26 Des 2026) — catatan internal; lihat migrasi 120000 utk keputusan owner.
 * Lampiran disimpan di disk 'local' (storage/app/private — TIDAK publik) dan
 * di-purge otomatis 3 bulan setelah due date (command memo:purge-lampiran).
 */
class Memo extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'isi',
        'prioritas',
        'ditugaskan_ke',
        'dibuat_oleh',
        'due_date',
        'lampiran_path',
        'lampiran_nama',
        'lampiran_size',
        'lampiran_dihapus_pada',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'lampiran_size' => 'integer',
            'lampiran_dihapus_pada' => 'datetime',
        ];
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function penerima()
    {
        return $this->belongsTo(User::class, 'ditugaskan_ke');
    }

    /** Label badge prioritas (Penting / Kritis). */
    public function getPrioritasLabelAttribute(): string
    {
        return $this->prioritas === 'kritis' ? 'Kritis' : 'Penting';
    }

    /** Kelas badge prioritas (pola badge laporan/riwayat). */
    public function getPrioritasBadgeClassAttribute(): string
    {
        return $this->prioritas === 'kritis'
            ? 'bg-red-100 text-red-800'
            : 'bg-amber-100 text-amber-800';
    }

    /**
     * Status due date: terlambat | jatuh tempo (<= 7 hari) | aman.
     * Return array(key,label,class) — siap render badge.
     */
    public function getDueStatusAttribute(): array
    {
        if (!$this->due_date) {
            return ['key' => 'aman', 'label' => '-', 'class' => 'bg-gray-100 text-gray-500'];
        }
        $today = now()->startOfDay();
        if ($this->due_date->lt($today)) {
            return ['key' => 'terlambat', 'label' => 'Terlambat', 'class' => 'bg-red-100 text-red-800'];
        }
        if ($this->due_date->lte($today->copy()->addDays(7))) {
            return ['key' => 'jatuh_tempo', 'label' => 'Jatuh Tempo', 'class' => 'bg-amber-100 text-amber-800'];
        }
        return ['key' => 'aman', 'label' => 'Aman', 'class' => 'bg-green-100 text-green-800'];
    }

    /** Lampiran masih ada (path terisi + file fisik ada di disk)? */
    public function getLampiranAktifAttribute(): bool
    {
        return !empty($this->lampiran_path)
            && Storage::disk('local')->exists($this->lampiran_path);
    }
}
