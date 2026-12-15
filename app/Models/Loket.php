<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loket extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'prefix',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    // Relations
    public function jenisPengujians()
    {
        return $this->hasMany(JenisPengujian::class, 'loket_id');
    }

    public function queues()
    {
        return $this->hasMany(Queue::class, 'type', 'prefix');
    }
}