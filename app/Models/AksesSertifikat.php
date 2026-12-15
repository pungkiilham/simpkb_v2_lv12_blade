<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AksesSertifikat extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'akses_sertifikat';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'idx';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'counter' => 'integer',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nouji',
        'kodewilayah',
        'counter',
        'signature',
        'created_at',
        'updated_at',
    ];
}
