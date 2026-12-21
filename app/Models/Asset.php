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

    public function histories()
    {
        return $this->hasMany(AssetHistory::class, 'asset_id')->orderByDesc('created_at');
    }
}
