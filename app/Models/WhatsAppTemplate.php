<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppTemplate extends Model
{
    protected $fillable = [
        'code',
        'fitur',
        'template_type',
        'reminder_days_before',
        'remind_once',
        'sort_order',
        'content',
        'usage_count',
        'is_active',
    ];

    protected $casts = [
        'usage_count' => 'integer',
        'is_active' => 'boolean',
        'reminder_days_before' => 'integer',
        'remind_once' => 'boolean',
        'sort_order' => 'integer',
    ];

    public static function getByCode(string $code)
    {
        return self::where('code', $code)->where('is_active', true)->first();
    }

    public static function getByFitur(string $fitur)
    {
        return self::where('fitur', $fitur)->where('is_active', true)->get();
    }

    public static function getReminderTemplates()
    {
        return self::query()
            ->whereIn('template_type', ['EXPIRING_SOON', 'EXPIRED'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
}
