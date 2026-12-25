<?php

namespace App\Http\Controllers;

use App\Models\ServerMonitorLog;
use App\Support\SystemStats;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SystemController extends Controller
{
    /** Halaman Monitor Server (menu 40, vendor-only) — pure Blade + fetch polling. */
    public function monitor(Request $request)
    {
        abort_unless(auth()->user()->canView(40), 403, 'Tidak punya hak akses monitor server.');

        $tanggal = (string) $request->query('tanggal', '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $tanggal = now()->format('Y-m-d');
        }
        $today = now()->format('Y-m-d');
        if ($tanggal > $today) {
            $tanggal = $today;
        }

        $prev = date('Y-m-d', strtotime($tanggal . ' -1 day'));
        $next = $tanggal < $today ? date('Y-m-d', strtotime($tanggal . ' +1 day')) : null;

        $payload = $this->payload();
        [$payload['today'], $payload['summary']] = $this->histori($tanggal);
        $payload['tanggal'] = $tanggal;

        return view('pages.monitor', [
            'd' => $payload,
            's' => $this->secondary(),
            'prev' => $prev,
            'next' => $next,
            'isToday' => $tanggal === $today,
        ]);
    }

    /** Endpoint polling JSON (dipanggil fetch tiap 10 detik dari halaman monitor). */
    public function data(Request $request)
    {
        abort_unless(auth()->user()->canView(40), 403, 'Tidak punya hak akses monitor server.');

        $payload = $this->payload();
        [$payload['today'], $payload['summary']] = $this->histori(now()->format('Y-m-d'));

        return response()->json($payload);
    }

    /** Export CSV log monitor per menit utk tanggal terpilih (menu 40). */
    public function export(Request $request)
    {
        abort_unless(auth()->user()->canView(40), 403, 'Tidak punya hak akses monitor server.');

        $tanggal = (string) $request->query('tanggal', '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $tanggal = now()->format('Y-m-d');
        }
        $filename = 'monitor-server-' . $tanggal . '.csv';

        return response()->streamDownload(function () use ($tanggal) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8 agar Excel rapi
            fputcsv($out, ['Waktu', 'CPU (%)', 'RAM (%)', 'RAM pakai (MB)', 'Disk (%)', 'Load 1m', 'Sesi aktif']);
            ServerMonitorLog::query()
                ->whereDate('sampled_at', $tanggal)
                ->orderBy('sampled_at')
                ->cursor()
                ->each(function ($r) use ($out) {
                    fputcsv($out, [
                        $r->sampled_at?->format('Y-m-d H:i:s') ?? '-',
                        $r->cpu_pct ?? '-',
                        $r->ram_pct ?? '-',
                        $r->ram_used_mb ?? '-',
                        $r->disk_pct ?? '-',
                        $r->load1 ?? '-',
                        $r->sessions ?? '-',
                    ]);
                });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ===== Payload live (display-ready: string tinggal tempel, angka utk bar) =====

    private function payload(): array
    {
        $cpu = SystemStats::cpu();
        $mem = SystemStats::mem();
        $disk = SystemStats::disk();
        $up = SystemStats::uptime();

        $hum = fn ($bytes) => $this->human($bytes);
        $humKB = fn ($kb) => $this->human(((int) $kb) * 1024);

        // sparkline: 60 sampel terakhir dari log (menit)
        $logs = ServerMonitorLog::query()
            ->where('sampled_at', '>=', now()->subMinutes(60))
            ->orderBy('sampled_at')
            ->get(['cpu_pct', 'ram_pct']);
        $sparkCpu = [];
        $sparkRam = [];
        foreach ($logs as $l) {
            $sparkCpu[] = $l->cpu_pct;
            $sparkRam[] = $l->ram_pct;
        }

        return [
            'ts' => now()->format('d/m/Y H:i:s'),
            'cpu' => [
                'pct_num' => $cpu['pct'] ?? 0,
                'pct' => ($cpu['pct'] ?? '-') . '%',
                'load' => number_format($cpu['load1'] ?? 0, 2) . ' / ' . number_format($cpu['load5'] ?? 0, 2) . ' / ' . number_format($cpu['load15'] ?? 0, 2),
                'cores' => $cpu['cores'],
            ],
            'mem' => [
                'pct_num' => $mem['pct'],
                'pct' => $mem['pct'] . '%',
                'detail' => 'Dipakai ' . $humKB($mem['used_kb']) . ' · tersedia ' . $humKB($mem['avail_kb'])
                    . ($mem['swap_total_kb'] > 0 ? ' · swap ' . $mem['swap_pct'] . '%' : ''),
            ],
            'disk' => [
                'pct_num' => $disk['pct'],
                'pct' => $disk['pct'] . '%',
                'detail' => 'Dipakai ' . $hum($disk['used']) . ' · bebas ' . $hum($disk['free']),
            ],
            'uptime' => ['label' => $up['label']],
            'spark' => [
                'cpu' => $this->pts($sparkCpu, 100),
                'ram' => $this->pts($sparkRam, 100),
            ],
            'today' => null,
            'summary' => null,
        ];
    }

    /** Kartu sekunder (MySQL/OPcache/Queue/App) — di-render server, tanpa live update. */
    private function secondary(): array
    {
        $mysql = ['version' => null, 'max_conn' => null, 'threads' => null, 'tables' => null, 'db_size_mb' => null, 'note' => null];
        try {
            $v = DB::selectOne('SELECT VERSION() AS v');
            $mysql['version'] = $v->v ?? null;
            $row = DB::selectOne('SELECT COUNT(*) AS c, COALESCE(SUM(data_length + index_length), 0) AS sz FROM information_schema.tables WHERE table_schema = DATABASE()');
            $mysql['tables'] = $row ? (int) $row->c : null;
            $mysql['db_size_mb'] = $row ? round(((float) $row->sz) / 1048576, 1) : null;
            try {
                $r = DB::selectOne('SHOW VARIABLES LIKE "max_connections"');
                $mysql['max_conn'] = $r ? (int) $r->Value : null;
            } catch (\Throwable $e) {
                $mysql['note'] = 'stat server MySQL butuh privilege PROCESS (tampil yang tersedia saja)';
            }
            try {
                $r = DB::selectOne('SHOW GLOBAL STATUS LIKE "Threads_connected"');
                $mysql['threads'] = $r ? (int) $r->Value : null;
            } catch (\Throwable $e) {
                // biarkan null
            }
        } catch (\Throwable $e) {
            $mysql['note'] = 'statistik DB tidak tersedia';
        }

        $opcache = ['available' => false, 'used_mb' => null, 'free_mb' => null, 'hit_rate' => null, 'cached_scripts' => null];
        if (function_exists('opcache_get_status')) {
            $st = @opcache_get_status(true);
            if ($st && !empty($st['opcache_enabled'])) {
                $mem = $st['memory_usage'] ?? [];
                $stats = $st['opcache_statistics'] ?? [];
                $opcache = [
                    'available' => true,
                    'used_mb' => isset($mem['used_memory']) ? round($mem['used_memory'] / 1048576, 1) : null,
                    'free_mb' => isset($mem['free_memory']) ? round($mem['free_memory'] / 1048576, 1) : null,
                    'hit_rate' => isset($stats['opcache_hit_rate']) ? round((float) $stats['opcache_hit_rate'], 1) : null,
                    'cached_scripts' => $stats['num_cached_scripts'] ?? null,
                ];
            }
        }

        $queue = ['pending' => 0, 'failed' => 0, 'by_queue' => [], 'note' => null];
        try {
            $queue['pending'] = DB::table('jobs')->count();
            foreach (DB::table('jobs')->select('queue', DB::raw('COUNT(*) AS c'))->groupBy('queue')->get() as $r) {
                $queue['by_queue'][$r->queue] = (int) $r->c;
            }
            $queue['failed'] = DB::table('failed_jobs')->count();
        } catch (\Throwable $e) {
            $queue['note'] = 'tabel queue tidak tersedia';
        }

        return [
            'mysql' => $mysql,
            'opcache' => $opcache,
            'queue' => $queue,
            'app' => [
                'laravel' => app()->version(),
                'php' => PHP_VERSION,
                'env' => app()->environment(),
                'hostname' => function_exists('gethostname') ? (@gethostname() ?: php_uname('n')) : php_uname('n'),
                'os' => php_uname('s') . ' ' . php_uname('r'),
                'db' => DB::connection()->getDatabaseName(),
            ],
        ];
    }

    /**
     * Histori per menit utk $tanggal → [todayPayload, summary] (null bila kosong).
     * Downsample merata <= 720 titik; polyline di-precompute (view/JS tinggal tempel).
     */
    private function histori(string $tanggal): array
    {
        $rows = ServerMonitorLog::query()
            ->whereDate('sampled_at', $tanggal)
            ->orderBy('sampled_at')
            ->get(['sampled_at', 'cpu_pct', 'ram_pct', 'sessions']);

        if ($rows->isEmpty()) {
            return [null, null];
        }

        $n = $rows->count();
        $step = $n > 720 ? (int) ceil($n / 720) : 1;
        $cpu = $ram = $ses = [];
        $labels = [];
        $sumCpu = $sumRam = $sumSes = 0.0;
        $maxCpu = $maxRam = $maxSes = 0.0;
        $cCpu = $cRam = $cSes = 0;

        foreach ($rows as $i => $r) {
            $c = $r->cpu_pct !== null ? (float) $r->cpu_pct : null;
            $m = $r->ram_pct !== null ? (float) $r->ram_pct : null;
            $sc = $r->sessions !== null ? (int) $r->sessions : null;

            if ($c !== null) { $sumCpu += $c; $cCpu++; $maxCpu = max($maxCpu, $c); }
            if ($m !== null) { $sumRam += $m; $cRam++; $maxRam = max($maxRam, $m); }
            if ($sc !== null) { $sumSes += $sc; $cSes++; $maxSes = max($maxSes, (float) $sc); }

            if ($i % $step === 0) {
                $labels[] = $r->sampled_at->format('H:i');
                $cpu[] = $c;
                $ram[] = $m;
                $ses[] = $sc;
            }
        }

        $sesMax = max(10, (int) ceil(($maxSes + 1) * 1.2));
        $mid = count($labels) > 1 ? $labels[intdiv(count($labels), 2)] : ($labels[0] ?? '-');

        $today = [
            'cpu' => $this->pts($cpu, 100),
            'ram' => $this->pts($ram, 100),
            'ses' => $this->pts($ses, $sesMax),
            'sesMax' => $sesMax,
            'x1' => $labels[0] ?? '',
            'x2' => $mid,
            'x3' => $labels[count($labels) - 1] ?? '',
        ];

        $summary = [
            'n' => $n,
            'avg_cpu' => $cCpu ? round($sumCpu / $cCpu, 1) . '%' : '-',
            'max_cpu' => $cCpu ? round($maxCpu, 1) . '%' : '-',
            'avg_ram' => $cRam ? round($sumRam / $cRam, 1) . '%' : '-',
            'max_ram' => $cRam ? round($maxRam, 1) . '%' : '-',
            'avg_ses' => $cSes ? round($sumSes / $cSes, 1) : '-',
            'max_ses' => (string) (int) $maxSes,
        ];

        return [$today, $summary];
    }

    /**
     * Bangun string points SVG (viewBox 0..100 x, 0..100 y terbalik) dari array nilai.
     * Null di-skip tanpa menggeser jarak (x pakai indeks asli).
     */
    private function pts(array $arr, float $max): string
    {
        $n = count($arr);
        if ($n < 2 || $max <= 0) {
            return '';
        }
        $out = [];
        foreach ($arr as $i => $v) {
            if ($v === null) {
                continue;
            }
            $x = round($i * (100 / ($n - 1)), 2);
            $y = round(100 - (max(0, min($max, (float) $v)) / $max) * 100, 2);
            $out[] = $x . ',' . $y;
        }
        return implode(' ', $out);
    }

    private function human($bytes): string
    {
        if (!$bytes) {
            return '-';
        }
        $u = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        $v = (float) $bytes;
        while ($v >= 1024 && $i < count($u) - 1) {
            $v /= 1024;
            $i++;
        }
        return round($v, $v >= 100 ? 0 : 1) . ' ' . $u[$i];
    }
}
