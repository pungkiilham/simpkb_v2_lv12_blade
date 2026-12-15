<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataKelasJalan extends Model
{
    protected $table = 'DataKlsJln';
    protected $primaryKey = 'kelasjalan_id';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'integer';

    protected $fillable = [
        'kelasjalan_id',
        'kelasjalan_code',
        'kelasjalan_name',
        'kelasjalan_desc',
        'muatan_sumbu_terberat',
        'vehicle_length',
        'vehicle_height',
        'vehicle_width',
    ];

    protected $casts = [
        'muatan_sumbu_terberat' => 'integer',
        'vehicle_length' => 'integer',
        'vehicle_height' => 'integer',
        'vehicle_width' => 'integer',
    ];
}
