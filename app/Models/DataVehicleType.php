<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataVehicleType extends Model
{
    protected $table = 'DataVehicleType';
    protected $primaryKey = 'vehicle_type_id';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'integer';

    protected $fillable = [
        'vehicle_type_id',
        'vehicle_type_code',
        'vehicle_type_name',
        'vehicle_type_desc',
    ];

    /**
     * Relasi ke data_sub_vehicles
     */
    public function subVehicles(): HasMany
    {
        return $this->hasMany(DataSubVehicle::class, 'vehicle_type_id', 'vehicle_type_id');
    }
}
