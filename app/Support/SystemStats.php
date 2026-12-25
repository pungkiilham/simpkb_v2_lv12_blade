<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Stat resource server — TANPA exec(): /proc + fungsi PHP + query DB.
 * Dipakai komponen Monitor Server (realtime) dan command monitor:sample
 * (logging per menit). Semua method degrade gracefully bila sumber tak ada.
 */
class SystemStats
{
    /** CPU: % nyata (sampling /proc/stat 250ms) + load average + core. */
    public static function cpu(): array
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
        $s1 = self::readCpuStat();
        if ($s1 !== null) {
            usleep(250000);
            $s2 = self::readCpuStat();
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
        ];
    }

    /** @return array{0:int,1:int}|null [total, idle] dari baris "cpu" /proc/stat */
    private static function readCpuStat(): ?array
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

    /** Memori dari /proc/meminfo (kB). */
    public static function mem(): array
    {
        $info = [];
        $mi = @file_get_contents('/proc/meminfo');
        if ($mi !== false) {
            foreach (explode("\n", $mi) as $line) {
                if (preg_match('/^(MemTotal|MemFree|MemAvailable|SwapTotal|SwapFree):\s+(\d+)/', $line, $m)) {
                    $info[$m[1]] = (int) $m[2];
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

    /** Disk partition yang menampung storage app. */
    public static function disk(): array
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

    /** Uptime dari /proc/uptime. */
    public static function uptime(): array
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

    /**
     * Proxy "traffic user": jumlah sesi aktif (last_activity dalam N menit).
     * Null bila tabel sessions tidak tersedia.
     */
    public static function sessions(int $withinMinutes = 15): ?int
    {
        try {
            return DB::table('sessions')
                ->where('last_activity', '>=', now()->subMinutes($withinMinutes)->getTimestamp())
                ->count();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
