<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConsumableItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'kode', 'nama', 'kategori', 'satuan', 'stok', 'stok_awal', 'stok_min',
        'harga_satuan', 'lokasi', 'kadaluarsa', 'catatan',
    ];

    protected $casts = [
        'kadaluarsa' => 'date',
        'harga_satuan' => 'decimal:2',
    ];

    public function mutations()
    {
        return $this->hasMany(ConsumableMutation::class, 'consumable_item_id')->orderByDesc('tanggal')->orderByDesc('created_at');
    }

    public function isLow(): bool
    {
        return $this->stok <= $this->stok_min;
    }
}
