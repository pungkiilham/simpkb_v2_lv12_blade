<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataArea extends Model
{
    protected $table = 'DataArea';
    protected $primaryKey = 'area_id';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'integer';

    protected $fillable = [
        'area_id',
        'area_code',
        'area_name',
        'area_address',
        'area_email',
        'area_pic',
        'area_telp',
        'area_active',
        'area_logo_active',
        'logo',
        'logo_gray',
    ];

    protected $casts = [
        'area_active' => 'boolean',
    ];
}
