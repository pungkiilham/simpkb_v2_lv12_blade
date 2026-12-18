<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpesifikasiKendaraan extends Model
{
    use HasFactory;
    protected $table = 'spesifikasi_kendaraans';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = ['id']; // P0 fix 15-12-2026: was [] (mass-assignment risk)

    public function jenis_bahan_bakars()
    {
        return $this->belongsTo(JenisBahanBakar::class, 'jenis_bahan_bakar_id');
    }
}
