<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KemampuanKendaraan extends Model
{
    use HasFactory;
    protected $table = 'kemampuan_kendaraans';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];
}
