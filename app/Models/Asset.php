<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'kode_inventaris', 'nama', 'kategori', 'merek', 'tipe', 'no_seri',
        'lokasi', 'tanggal_perolehan', 'harga_perolehan', 'kondisi', 'status',
        'custodian_id', 'foto', 'catatan',
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'harga_perolehan' => 'decimal:2',
    ];

    public const KONDISI = ['baek' => 'Baik', 'kurang' => 'Kurang Baik', 'rusak' => 'Rusak', 'hilang' => 'Hilang'];
    public const STATUS = ['aktif' => 'Aktif', 'servis' => 'Servis', 'pensiun' => 'Pensiun'];

    public function custodian()
    {
        return $this->belongsTo(User::class, 'custodian_id');
    }

    public function photos()
    {
        return $this->hasMany(AssetPhoto::class, 'asset_id')->orderBy('position');
    }

    public function maintenances()
    {
        return $this->hasMany(AssetMaintenance::class, 'asset_id');
    }

    /**
     * Badge kondisi perawatan ringkas untuk list/detail:
     * rusak | terlambat | jatuh_tempo | aman (prioritas seperti urutan ini).
     */
    public function getPerawatanBadgeAttribute(): array
    {
        $jadwal = $this->relationLoaded('maintenances')
            ? $this->maintenances->where('status', 'terjadwal')->values()
            : $this->maintenances()->where('status', 'terjadwal')->get();

        if ($this->kondisi === 'rusak' || $this->status === 'servis') {
            return ['key' => 'rusak', 'label' => 'Rusak/Servis', 'class' => 'bg-red-100 text-red-800'];
        }
        if ($jadwal->contains(fn ($m) => $m->isOverdue())) {
            return ['key' => 'terlambat', 'label' => 'Terlambat', 'class' => 'bg-red-100 text-red-800'];
        }
        if ($jadwal->contains(fn ($m) => $m->isDueSoon(7))) {
            return ['key' => 'jatuh_tempo', 'label' => 'Jatuh Tempo', 'class' => 'bg-yellow-100 text-yellow-800'];
        }
        return ['key' => 'aman', 'label' => 'Aman', 'class' => 'bg-green-100 text-green-800'];
    }

    public function histories()
    {
        return $this->hasMany(AssetHistory::class, 'asset_id')->orderByDesc('created_at');
    }
}
