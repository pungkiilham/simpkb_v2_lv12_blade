<?php

namespace App\Livewire\System;

use App\Models\ServerMonitorLog;
use App\Support\SystemStats;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

/**
 * Monitor Server — pemakaian resource VPS read-only (menu 40, KHUSUS vendor).
 * Real-time (wire:poll 10d) + histori per menit dari server_monitor_logs
 * (logging cron monitor:sample) dengan grafik harian + ringkasan avg/peak.
 * TANPA exec(): /proc + fungsi PHP + query DB (degrade gracefully).
 */
class ServerMonitor extends Component
{
    public array $cpuHistory = [];
    public array $ramHistory = [];
    public string $tanggal = '';

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    public function geserTanggal(int $hari): void
    {
        try {
            $ts = strtotime($this->tanggal . ' ' . $hari . ' day');
            $this->tanggal = $ts ? date('Y-m-d', $ts) : now()->format('Y-m-d');
        } catch (\Throwable $e) {
            $this->tanggal = now()->format('Y-m-d');
        }
        if ($this->tanggal > now()->format('Y-m-d')) {
            $this->tanggal = now()->format('Y-m-d'); // tak ada masa depan
        }
    }

    public function render()
    {
        abort_unless(auth()->user()->canView(40), 403, 'Tidak punya hak akses monitor server.');

        $cpu = SystemStats::cpu();
        $mem = SystemStats::mem();

        $this->cpuHistory[] = $cpu['pct'];
        $this->ramHistory[] = $mem['pct'];
        if (count($this->cpuHistory) > 60) {
            array_shift($this->cpuHistory);
        }
        if (count($this->ramHistory) > 60) {
            array_shift($this->ramHistory);
        }

        [$hist, $summary] = $this->historiHarian();

        return view('livewire.system.server-monitor', [
            's' => [
                'cpu' => $cpu,
                'mem' => $mem,
                'disk' => SystemStats::disk(),
                'uptime' => SystemStats::uptime(),
                'mysql' => $this->mysqlStats(),
                'opcache' => $this->opcacheStats(),
                'queue' => $this->queueStats(),
                'app' => $this->appInfo(),
            ],
            'hist' => $hist,
            'summary' => $summary,
            'ts' => now()->format('d/m/Y H:i:s'),
        ]);
    }

    /**
     * Data grafik per menit utk tanggal terpilih (downdsample <= 720 titik)
     * + ringkasan avg/peak. Return [hist, summary].
     */
    private function historiHarian(): array
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->tanggal)) {
            $this->tanggal = now()->format('Y-m-d');
        }
        $rows = ServerMonitorLog::query()
            ->whereDate('sampled_at', $this->tanggal)
            ->orderBy('sampled_at')
            ->get(['sampled_at', 'cpu_pct', 'ram_pct', 'sessions']);

        $n = $rows->count();
        if ($n === 0) {
            return [[], null];
        }

        // downsample merata bila > 720 sampel
        $step = $n > 720 ? (int) ceil($n / 720) : 1;
        $labels = $cpu = $ram = $ses = [];
        $sumCpu = $sumRam = $sumSes = 0.0;
        $maxCpu = $maxRam = $maxSes = 0.0;
        $cntCpu = $cntRam = $cntSes = 0;

        foreach ($rows as $i => $r) {
            $c = $r->cpu_pct !== null ? (float) $r->cpu_pct : null;
            $m = $r->ram_pct !== null ? (float) $r->ram_pct : null;
            $sc = $r->sessions !== null ? (int) $r->sessions : null;

            // ringkasan dihitung dari SEMUA sampel (bukan yang ter-downsample)
            if ($c !== null) { $sumCpu += $c; $cntCpu++; $maxCpu = max($maxCpu, $c); }
            if ($m !== null) { $sumRam += $m; $cntRam++; $maxRam = max($maxRam, $m); }
            if ($sc !== null) { $sumSes += $sc; $cntSes++; $maxSes = max($maxSes, (float) $sc); }

            if ($i % $step === 0) {
                $labels[] = $r->sampled_at->format('H:i');
                $cpu[] = $c;
                $ram[] = $m;
                $ses[] = $sc;
            }
        }

        $summary = [
            'n' => $n,
            'avg_cpu' => $cntCpu ? round($sumCpu / $cntCpu, 1) : null,
            'max_cpu' => $cntCpu ? round($maxCpu, 1) : null,
            'avg_ram' => $cntRam ? round($sumRam / $cntRam, 1) : null,
            'max_ram' => $cntRam ? round($maxRam, 1) : null,
            'avg_ses' => $cntSes ? round($sumSes / $cntSes, 1) : null,
            'max_ses' => (int) $maxSes,
        ];

        return [[
            'labels' => $labels,
            'cpu' => $cpu,
            'ram' => $ram,
            'ses' => $ses,
            'jam_pertama' => $rows->first()->sampled_at->format('H:i'),
            'jam_terakhir' => $rows->last()->sampled_at->format('H:i'),
        ], $summary];
    }

    // ===== MySQL =====

    private function mysqlStats(): array
    {
        $out = [
            'version' => null, 'max_conn' => null, 'threads' => null,
            'tables' => null, 'db_size_mb' => null, 'note' => null,
        ];
        try {
            $v = DB::selectOne('SELECT VERSION() AS v');
            $out['version'] = $v->v ?? null;
            $row = DB::selectOne('SELECT COUNT(*) AS c, COALESCE(SUM(data_length + index_length), 0) AS sz FROM information_schema.tables WHERE table_schema = DATABASE()');
            $out['tables'] = $row ? (int) $row->c : null;
            $out['db_size_mb'] = $row ? round(((float) $row->sz) / 1048576, 1) : null;
            try {
                $r = DB::selectOne('SHOW VARIABLES LIKE "max_connections"');
                $out['max_conn'] = $r ? (int) $r->Value : null;
            } catch (\Throwable $e) {
                $out['note'] = 'stat server MySQL butuh privilege PROCESS (tampil yang tersedia saja)';
            }
            try {
                $r = DB::selectOne('SHOW GLOBAL STATUS LIKE "Threads_connected"');
                $out['threads'] = $r ? (int) $r->Value : null;
            } catch (\Throwable $e) {
                // biarkan null
            }
        } catch (\Throwable $e) {
            $out['note'] = 'statistik DB tidak tersedia';
        }
        return $out;
    }

    // ===== OPCACHE =====

    private function opcacheStats(): array
    {
        if (!function_exists('opcache_get_status')) {
            return ['available' => false];
        }
        $st = @opcache_get_status(true);
        if (!$st || empty($st['opcache_enabled'])) {
            return ['available' => false];
        }
        $mem = $st['memory_usage'] ?? [];
        $stats = $st['opcache_statistics'] ?? [];
        return [
            'available' => true,
            'used_mb' => isset($mem['used_memory']) ? round($mem['used_memory'] / 1048576, 1) : null,
            'free_mb' => isset($mem['free_memory']) ? round($mem['free_memory'] / 1048576, 1) : null,
            'hit_rate' => isset($stats['opcache_hit_rate']) ? round((float) $stats['opcache_hit_rate'], 1) : null,
            'cached_scripts' => $stats['num_cached_scripts'] ?? null,
        ];
    }

    // ===== QUEUE =====

    private function queueStats(): array
    {
        $out = ['pending' => 0, 'failed' => 0, 'by_queue' => [], 'note' => null];
        try {
            $out['pending'] = DB::table('jobs')->count();
            foreach (DB::table('jobs')->select('queue', DB::raw('COUNT(*) AS c'))->groupBy('queue')->get() as $r) {
                $out['by_queue'][$r->queue] = (int) $r->c;
            }
            $out['failed'] = DB::table('failed_jobs')->count();
        } catch (\Throwable $e) {
            $out['note'] = 'tabel queue tidak tersedia';
        }
        return $out;
    }

    // ===== APLIKASI =====

    private function appInfo(): array
    {
        return [
            'laravel' => app()->version(),
            'php' => PHP_VERSION,
            'env' => app()->environment(),
            'hostname' => function_exists('gethostname') ? (@gethostname() ?: php_uname('n')) : php_uname('n'),
            'os' => php_uname('s') . ' ' . php_uname('r'),
            'db' => DB::connection()->getDatabaseName(),
        ];
    }
}
