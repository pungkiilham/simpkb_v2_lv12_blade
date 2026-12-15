<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class WhatsAppSetting extends Model
{
    protected $table = 'whatsapp_settings';

    protected $fillable = [
        'msisdn',
        'bearer_token',
        'basic_password',
        'is_connected',
        'last_status_message',
        'last_checked_at',
    ];

    protected $casts = [
        'is_connected' => 'boolean',
        'last_checked_at' => 'datetime',
    ];

    public function setBearerTokenAttribute($value): void
    {
        $this->attributes['bearer_token'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getBearerTokenAttribute($value): ?string
    {
        if (!$value) {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function setBasicPasswordAttribute($value): void
    {
        $this->attributes['basic_password'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getBasicPasswordAttribute($value): ?string
    {
        if (!$value) {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function getSettings(): self
    {
        return static::firstOrCreate([], [
            'basic_password' => 'ThisIsPassword',
            'is_connected' => false,
        ]);
    }
}
