<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataBrand extends Model
{
    protected $table = 'DataBrand';
    protected $primaryKey = 'vehicle_brand_id';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'integer';

    protected $fillable = [
        'vehicle_brand_id',
        'vehicle_brand_code',
        'vehicle_brand_name',
        'vehicle_brand_desc',
    ];

    /**
     * Relasi ke DataVarianType
     */
    public function varianTypes()
    {
        return $this->hasMany(DataVarianType::class, 'vehicle_brand_id', 'vehicle_brand_id');
    }
}
