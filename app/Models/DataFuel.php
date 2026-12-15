<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataFuel extends Model
{
    protected $table = 'DataFuel';
    protected $primaryKey = 'fuel_id';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'integer';

    protected $fillable = [
        'fuel_id',
        'fuel_name',
        'fuel_desc',
    ];
}
