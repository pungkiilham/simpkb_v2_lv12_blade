<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataIssuance extends Model
{
    protected $table = 'DataIssuance';
    protected $primaryKey = 'issuance_id';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'integer';

    protected $fillable = [
        'issuance_id',
        'issuance_code',
        'issuance_name',
        'issuance_desc',
    ];
}
