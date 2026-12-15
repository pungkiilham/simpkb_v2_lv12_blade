<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisKendaraan extends Model
{
    use HasFactory;

    protected $table = 'jenis_kendaraans';

    // id is auto-increment integer (default for increments)
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'name',
    ];

    protected $casts = [
        'id' => 'integer',
    ];

    // Relations
    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'jenis_kendaraan_id', 'id');
    }

    public function kendaraans()
    {
        return $this->hasMany(Kendaraan::class, 'jenis_kendaraan_id', 'id');
    }
}
