<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Dokumentasi foto satu record perawatan (maks 5, auto-kompres ≤600px
 * saat upload — pola sama dengan AssetPhoto).
 */
class AssetMaintenancePhoto extends Model
{
    protected $table = 'asset_maintenance_photos';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['maintenance_id', 'path', 'position'];

    public function maintenance(): BelongsTo
    {
        return $this->belongsTo(AssetMaintenance::class, 'maintenance_id');
    }
}
