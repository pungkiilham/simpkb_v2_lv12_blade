<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaVehicleReminder extends Model
{
    protected $table = 'wa_vehicle_reminders';

    protected $fillable = [
        'kendaraan_id',
        'template_id',
        'template_code',
        'reminder_type',
        'nomor_wa',
        'tanggal_mati_uji',
        'scheduled_at',
        'sent_at',
        'status',
        'attempt_count',
        'message_rendered',
        'last_error',
    ];

    protected $casts = [
        'tanggal_mati_uji' => 'date',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
        'attempt_count' => 'integer',
    ];

    public function template()
    {
        return $this->belongsTo(WhatsAppTemplate::class, 'template_id');
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id', 'id');
    }
}
