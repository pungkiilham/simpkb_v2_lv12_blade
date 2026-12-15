<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataUser extends Model
{
    protected $table = 'DataUser';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'integer';

    protected $fillable = [
        'user_id',
        'job_type_id',
        'job_type_code',
        'job_type_name',
        'job_id',
        'job_code',
        'job_name',
        'identity_number',
        'full_name',
        'pangkat',
        'email',
        'phone_number',
        'address',
        'sign_active',
        'sign1',
        'sign2',
        'sign3',
        'job_active',
    ];

    protected $casts = [
        'sign_active' => 'integer',
    ];
}
