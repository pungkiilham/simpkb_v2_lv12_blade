<?php

namespace App\Livewire\System;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

/**
 * Monitor Server — pemakaian resource VPS read-only (menu 40).
 * TANPA exec(): CPU/RAM/uptime dari /proc, disk dari fungsi PHP, MySQL/opcache/queue
 * dari query — semua degrade gracefully bila privilege/ekstensi tidak tersedia.
 * Auto-refresh wire:poll.visible 10d; history 60 sampel disimpan di property
 * Livewire (persist antar poll) untuk sparkline.
 */
class ServerMonitor extends Component
{
    public array $cpuHistory = [];
    public array $ramHistory = [];

    public function render()
    {
        abort_unless(auth()->user()->canView(40), 403, 'Tidak punya hak akses monitor server.');

        $cpu = $this->cpuStats();
        $mem = $this->memStats();

        $this->cpuHistory[] = $cpu['pct'];
        $this->ramHistory[] = $mem['pct'];
        if (count($this->cpuHistory) > 60) {
            array_shift($this->cpuHistory);
        }
        if (count($this->ramHistory) > 60) {
            array_shift($this->ramHistory);
        }

        return view('livewire.system.server-monitor', [
            's' => [
                'cpu' => $cpu,
                'mem' => $mem,
                'disk' => $this->diskStats(),
                'uptime' => $this->uptime(),
                'mysql' => $this->mysqlStats(),
                'opcache' => $this->opcacheStats(),
                'queue' => $this->queueStats(),
                'app' => $this->appInfo(),
            ],
            'ts' => now()->format('d/m/Y H:i:s'),
        ]);
    }

    // ===== CPU =====

    private function cpuStats(): array
    {
        $cores = 1;
        $c = @file_get_contents('/proc/cpuinfo');
        if ($c !== false) {
            $n = preg_match_all('/^processor\s*:/m', $c);
            if ($n > 0) {
                $cores = $n;
            }
        }

        $load = [null, null, null];
        $la = @file_get_contents('/proc/loadavg');
        if ($la !== false) {
            $p = explode(' ', trim($la));
            $load = [floatval($p[0] ?? 0), floatval($p[1] ?? 0), floatval($p[2] ?? 0)];
        }

        $pct = null;
        $s1 = $this->readCpuStat();
        if ($s1 !== null) {
            usleep(250000); // sampel 250ms untuk hitung % nyata
            $s2 = $this->readCpuStat();
            if ($s2 !== null) {
                $dTotal = $s2[0] - $s1[0];
                $dIdle = $s2[1] - $s1[1];
                if ($dTotal > 0) {
                    $pct = round(max(0, min(100, (1 - $dIdle / $dTotal) * 100)), 1);
                }
            }
        }

        return [
            'cores' => $cores,
            'load1' => $load[0],
            'load5' => $load[1],
            'load15' => $load[2],
            'pct' => $pct,
            'per_core' => $pct !== null ? round($pct / max(1, $cores), 1) : null,
        ];
    }

    /** @return array{0:int,1:int}|null [total, idle] dari baris "cpu" /proc/stat */
    private function readCpuStat(): ?array
    {
        $stat = @file_get_contents('/proc/stat');
        if ($stat === false) {
            return null;
        }
        if (preg_match('/^cpu\s+(.+)$/m', $stat, $m)) {
            $v = array_map('intval', preg_split('/\s+/', trim($m[1])));
            $idle = ($v[3] ?? 0) + ($v[4] ?? 0); // idle + iowait
            return [array_sum($v), $idle];
        }
        return null;
    }

    // ===== MEMORI =====

    private function memStats(): array
    {
        $info = [];
        $mi = @file_get_contents('/proc/meminfo');
        if ($mi !== false) {
            foreach (explode("\n", $mi) as $line) {
                if (preg_match('/^(MemTotal|MemFree|MemAvailable|SwapTotal|SwapFree):\s+(\d+)/', $line, $m)) {
                    $info[$m[1]] = (int) $m[2]; // kB
                }
            }
        }
        $total = $info['MemTotal'] ?? 0;
        $avail = $info['MemAvailable'] ?? ($info['MemFree'] ?? 0);
        $used = max(0, $total - $avail);
        $swapT = $info['SwapTotal'] ?? 0;
        $swapF = $info['SwapFree'] ?? 0;

        return [
            'total_kb' => $total,
            'used_kb' => $used,
            'avail_kb' => $avail,
            'pct' => $total > 0 ? round($used / $total * 100, 1) : 0,
            'swap_total_kb' => $swapT,
            'swap_used_kb' => max(0, $swapT - $swapF),
            'swap_pct' => $swapT > 0 ? round(($swapT - $swapF) / $swapT * 100, 1) : 0,
        ];
    }

    // ===== DISK =====

    private function diskStats(): array
    {
        $path = storage_path('app');
        $total = @disk_total_space($path) ?: (@disk_total_space('/') ?: 0);
        $free = @disk_free_space($path) ?: (@disk_free_space('/') ?: 0);
        $used = max(0, $total - $free);
        return [
            'total' => $total,
            'used' => $used,
            'free' => $free,
            'pct' => $total > 0 ? round($used / $total * 100, 1) : 0,
        ];
    }

    // ===== UPTIME =====

    private function uptime(): array
    {
        $sec = 0;
        $u = @file_get_contents('/proc/uptime');
        if ($u !== false) {
            $sec = (int) explode(' ', trim($u))[0];
        }
        $d = intdiv($sec, 86400);
        $h = intdiv($sec % 86400, 3600);
        $m = intdiv($sec % 3600, 60);
        $label = ($d > 0 ? $d . 'd ' : '') . $h . 'j ' . $m . 'm';
        return ['sec' => $sec, 'label' => $label];
    }

    // ===== MYSQL =====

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
