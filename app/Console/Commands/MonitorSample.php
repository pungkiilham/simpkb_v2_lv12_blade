<?php

namespace App\Console\Commands;

use App\Models\ServerMonitorLog;
use App\Support\SystemStats;
use Illuminate\Console\Command;

/**
 * Sample resource server per menit (dijalankan cron `* * * * *`).
 * Menulis 1 baris ke server_monitor_logs + prune retensi (default 90 hari).
 */
class MonitorSample extends Command
{
    protected $signature = 'monitor:sample {--keep=90 : retensi log dalam hari}';

    protected $description = 'Catat pemakaian resource server (CPU/RAM/disk/sesi) per menit untuk Monitor Server';

    public function handle(): int
    {
        $cpu = SystemStats::cpu();
        $mem = SystemStats::mem();
        $disk = SystemStats::disk();

        ServerMonitorLog::create([
            'sampled_at' => now(),
            'cpu_pct' => $cpu['pct'],
            'ram_pct' => $mem['pct'],
            'ram_used_mb' => (int) round($mem['used_kb'] / 1024),
            'disk_pct' => $disk['pct'],
            'load1' => $cpu['load1'],
            'sessions' => SystemStats::sessions(),
        ]);

        $keep = max(1, (int) $this->option('keep'));
        $deleted = ServerMonitorLog::where('sampled_at', '<', now()->subDays($keep))
            ->limit(2000)->delete();
        if ($deleted > 0) {
            $this->line("prune: $deleted baris lama dihapus (retensi $keep hari)");
        }

        return self::SUCCESS;
    }
}
