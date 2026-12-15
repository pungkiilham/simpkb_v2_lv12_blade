<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisPengujian extends Model
{
    use HasFactory;

    protected $table = 'jenis_pengujians';

    protected $fillable = [
        'name',
        'group',
        'loket_id',
        'issuance_id',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    // Relations
    public function loket()
    {
        return $this->belongsTo(Loket::class, 'loket_id');
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'jenis_pengujian_id');
    }

    public function queues()
    {
        return $this->hasMany(Queue::class, 'jenis_pengujian_id');
    }
}
