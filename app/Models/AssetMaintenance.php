<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Record perawatan aset tetap — jadwal berbasis waktu (time-based) dengan
 * opsi auto-berulang (interval_bulan). Status: terjadwal → selesai/batal.
 * Record "selesai" = riwayat permanen (tidak bisa dihapus demi audit).
 */
class AssetMaintenance extends Model
{
    protected $table = 'asset_maintenances';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'asset_id',
        'jenis',
        'judul',
        'tanggal_jadwal',
        'status',
        'catatan_rencana',
        'tanggal_selesai',
        'catatan_pelaksanaan',
        'pelaksana',
        'interval_bulan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_jadwal' => 'date',
        'tanggal_selesai' => 'date',
        'interval_bulan' => 'integer',
    ];

    public const JENIS = [
        'rutin' => 'Rutin',
        'perbaikan' => 'Perbaikan',
        'inspeksi' => 'Inspeksi',
    ];

    public const STATUS = [
        'terjadwal' => 'Terjadwal',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(AssetMaintenancePhoto::class, 'maintenance_id')->orderBy('position');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? $this->jenis;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    /** Jadwal lewat tempo (belum selesai & tanggalnya sudah lewat). */
    public function isOverdue(): bool
    {
        return $this->status === 'terjadwal'
            && $this->tanggal_jadwal
            && $this->tanggal_jadwal->isBefore(now()->startOfDay());
    }

    /** Jatuh tempo dalam N hari ke depan (default 7). */
    public function isDueSoon(int $days = 7): bool
    {
        return $this->status === 'terjadwal'
            && $this->tanggal_jadwal
            && !$this->isOverdue()
            && $this->tanggal_jadwal->lessThanOrEqualTo(now()->startOfDay()->addDays($days));
    }
}
