<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VarianData extends Model
{
    protected $table = 'VarianData';
    protected $primaryKey = 'vehicle_varian_id';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'vehicle_varian_id',
        'vehicle_varian_type_id',
        'vehicle_varian_code',
        'vehicle_varian_name',
        'vehicle_varian_desc',
    ];

    /**
     * Relasi ke DataVarianType
     */
    public function varianType()
    {
        return $this->belongsTo(DataVarianType::class, 'vehicle_varian_type_id', 'vehicle_varian_type_id');
    }
}
