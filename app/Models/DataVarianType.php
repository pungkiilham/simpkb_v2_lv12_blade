<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataVarianType extends Model
{
    protected $table = 'DataVarianType';
    protected $primaryKey = 'vehicle_varian_type_id';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'vehicle_varian_type_id',
        'vehicle_brand_id',
        'vehicle_varian_type_code',
        'vehicle_varian_type_name',
        'vehicle_varian_type_desc',
    ];

    /**
     * Relasi ke DataBrand
     */
    public function brand()
    {
        return $this->belongsTo(DataBrand::class, 'vehicle_brand_id', 'vehicle_brand_id');
    }

    /**
     * Relasi ke VarianData
     */
    public function varians()
    {
        return $this->hasMany(VarianData::class, 'vehicle_varian_type_id', 'vehicle_varian_type_id');
    }
}
