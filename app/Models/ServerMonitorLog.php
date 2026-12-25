<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Log pemakaian resource server per menit (command monitor:sample via cron).
 * Sumber grafik histori harian halaman Monitor Server. Retensi default 90 hari
 * (auto-prune di command).
 */
class ServerMonitorLog extends Model
{
    protected $table = 'server_monitor_logs';

    protected $fillable = [
        'sampled_at',
        'cpu_pct',
        'ram_pct',
        'ram_used_mb',
        'disk_pct',
        'load1',
        'sessions',
    ];

    protected $casts = [
        'sampled_at' => 'datetime',
        'cpu_pct' => 'float',
        'ram_pct' => 'float',
        'ram_used_mb' => 'integer',
        'disk_pct' => 'float',
        'load1' => 'float',
        'sessions' => 'integer',
    ];
}
