<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataSubVehicle extends Model
{
    protected $table = 'DataSubVehicle';
    protected $primaryKey = 'vehicle_sub_id';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'integer';

    protected $fillable = [
        'vehicle_sub_id',
        'vehicle_type_id',
        'vehicle_sub_code',
        'vehicle_sub_name',
        'vehicle_sub_desc',
    ];

    /**
     * Relasi ke data_vehicle_types
     */
    public function vehicleType(): BelongsTo
    {
        return $this->belongsTo(DataVehicleType::class, 'vehicle_type_id', 'vehicle_type_id');
    }
}
