<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsumableMutation extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['consumable_item_id', 'tipe', 'qty', 'stok_sesudah', 'user_id', 'tanggal', 'catatan'];

    protected $casts = ['tanggal' => 'date'];

    public const TIPE = ['masuk' => 'Masuk', 'keluar' => 'Keluar', 'koreksi' => 'Koreksi'];

    public function item()
    {
        return $this->belongsTo(ConsumableItem::class, 'consumable_item_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
