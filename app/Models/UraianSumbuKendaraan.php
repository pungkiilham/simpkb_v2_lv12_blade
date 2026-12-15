<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UraianSumbuKendaraan extends Model
{
    use HasFactory;
    protected $table = 'uraian_sumbu_kendaraans';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];
}
