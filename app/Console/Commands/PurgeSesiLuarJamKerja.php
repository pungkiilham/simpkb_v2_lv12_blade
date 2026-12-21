<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Purge semua sesi login DI LUAR jam kerja (window 17:00–06:00 WIB) —
 * dilengkapi middleware CekJamKerja: sesi yang menganggur pun dihapus dari
 * storage sehingga cookie sesi yang tertinggal/tidak dipakai tidak bisa
 * lingering di luar jam kerja ("logout tiap 1 jam biar akun tidak
 * disalahgunakan" — keputusan owner 21 Des 2026).
 *
 * Dijalankan per jam via cron (menit-05) atau scheduler Laravel:
 *   * 5 * * * * cd /var/www/simpkb_v21 && php artisan jamkerja:purge-sesi
 * Command ini sendiri yang memeriksa window & flag aktif — aman dipanggil
 * kapan pun.
 */
class PurgeSesiLuarJamKerja extends Command
{
    protected $signature = 'jamkerja:purge-sesi';

    protected $description = 'Hapus semua sesi login di luar jam kerja (window 17:00–06:00 WIB)';

    public function handle(): int
    {
        $cfg = config('jamkerja');
        if (empty($cfg['aktif'])) {
            $this->line('Jam kerja nonaktif — purge dilewati.');
            return self::SUCCESS;
        }

        $now = now();
        $menit = $now->hour * 60 + $now->minute;
        $toMin = fn (string $s): int => ((int) substr($s, 0, 2)) * 60 + ((int) substr($s, 3, 2));
        $dalamJamKerja = $menit >= $toMin($cfg['logout_selesai']) && $menit < $toMin($cfg['logout_mulai']);
        if ($dalamJamKerja) {
            $this->line('Dalam jam kerja — purge dilewati.');
            return self::SUCCESS;
        }

        $driver = config('session.driver');
        if ($driver === 'database') {
            $n = DB::table(config('session.table', 'sessions'))->delete();
            $this->info("Purge {$n} sesi database (di luar jam kerja).");
        } elseif ($driver === 'file') {
            $n = 0;
            foreach (glob(storage_path('framework/sessions/*')) ?: [] as $f) {
                if (is_file($f)) {
                    @unlink($f);
                    $n++;
                }
            }
            $this->info("Purge {$n} file sesi (di luar jam kerja).");
        } else {
            $this->warn("Driver sesi '{$driver}' — purge tidak didukung.");
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
