<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Memo Internal (26 Des 2026, rev-2) — catatan internal DISHUB Kota Batu.
 *
 * Keputusan owner:
 * - Dilihat SEMUA role (login); CRUD hanya role dgn privilege edit menu 41
 *   (admin/verifikator/vendor/superadmin) — ditegakkan menuPrivilege di routes.
 * - Prioritas 3 level: normal | penting | urgent.
 * - Penugasan MULTIPLE (pivot memo_users); kosong = untuk semua.
 * - Lampiran MAJEMUK (memo_files, disk local/private) — purge otomatis 3 bulan
 *   setelah due date (command memo:purge-lampiran + cron harian).
 * - STATUS: draft (default — hanya terlihat pembuat & yg boleh edit) |
 *   terbit (terlihat semua). "Nanti akan disimpan di draft" (owner 26 Des).
 */
class Memo extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'isi',
        'prioritas',
        'status',
        'dibuat_oleh',
        'due_date',
        'selesai_pada',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'selesai_pada' => 'datetime',
        ];
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    /** Ditugaskan kepada (pivot memo_users — multiple). */
    public function penerima()
    {
        return $this->belongsToMany(User::class, 'memo_users', 'memo_id', 'user_id');
    }

    public function files()
    {
        return $this->hasMany(MemoFile::class)->orderBy('id');
    }

    /** Label prioritas (3 level — rev-2). */
    public function getPrioritasLabelAttribute(): string
    {
        return match ($this->prioritas) {
            'urgent' => 'Urgent',
            'penting' => 'Penting',
            default => 'Normal',
        };
    }

    /** Kelas badge prioritas (pola badge laporan/riwayat). */
    public function getPrioritasBadgeClassAttribute(): string
    {
        return match ($this->prioritas) {
            'urgent' => 'bg-red-100 text-red-800',
            'penting' => 'bg-amber-100 text-amber-800',
            default => 'bg-blue-100 text-blue-800',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'draft' ? 'Draft' : 'Terbit';
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return $this->status === 'draft'
            ? 'bg-gray-100 text-gray-600'
            : 'bg-green-100 text-green-800';
    }

    /**
     * Label penugasan utk list/modal/log: semua user aktif ter-assign →
     * "Semua orang (N user)"; selain itu daftar nama. (Kosong = tanpa tugas
     * spesifik — ditangani terpisah di view.)
     */
    public function getTugasLabelAttribute(): string
    {
        if ($this->penerima->isEmpty()) {
            return '-';
        }
        $aktif = User::where('active', 1)->count();
        if ($aktif > 0 && $this->penerima->count() >= $aktif) {
            return 'Semua orang (' . $this->penerima->count() . ' user)';
        }

        return $this->penerima->map(fn ($u) => $u->nama_lengkap ?: $u->username)->implode(', ');
    }

    /**
     * Status due date: selesai (ditandai selesai — tidak dihitung terlambat) |
     * terlambat | jatuh tempo (<= 7 hari) | aman.
     * Return array(key,label,class) — siap render badge.
     */
    public function getDueStatusAttribute(): array
    {
        if ($this->selesai_pada) {
            return ['key' => 'selesai', 'label' => 'Selesai', 'class' => 'bg-emerald-100 text-emerald-800'];
        }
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
}
