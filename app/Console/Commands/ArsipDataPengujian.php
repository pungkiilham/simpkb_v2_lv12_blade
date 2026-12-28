<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Support\TglUji;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * data:arsip-datapengujian (28 Des 2026) — Fase-3 otomatisasi fix BLUE.
 *
 * Memindahkan baris `datapengujian` yang lebih tua dari cutoff (default: 2 bulan)
 * ke `datapengujian_arsip` + men-stempel `diarsipkan_pada`, supaya payload query
 * app BLUE (SELECT * ... LIMIT 1000 via port 3306) tetap kecil.
 *
 * Jalankan manual atau via cron bulanan:
 *   php artisan data:arsip-datapengujian            --bulan=2
 *   php artisan data:arsip-datapengujian --dry-run  (hanya hitung)
 *
 * Log: setiap eksekusi nyata mencatat ke activity_logs (user_name SYSTEM)
 * supaya bisa ditraceback dari menu Log Aktivitas.
 */
class ArsipDataPengujian extends Command
{
    protected $signature = 'data:arsip-datapengujian
                            {--bulan=2 : Simpan berapa bulan data terbaru di tabel aktif}
                            {--dry-run : Hanya hitung, tanpa memindahkan apa pun}';

    protected $description = 'Arsipkan baris datapengujian lama ke datapengujian_arsip agar payload app BLUE tetap kecil';

    public function handle(): int
    {
        $bulan  = max(1, (int) $this->option('bulan'));
        $cutoff = now()->subMonths($bulan)->toDateString();
        $pred   = TglUji::PARSE_SQL . ' < ?';
        $bind   = [$cutoff . ' 00:00:00'];

        $total = DB::table('datapengujian')->count();
        $akan  = DB::table('datapengujian')->whereRaw($pred, $bind)->count();

        $this->info("cutoff={$cutoff} | aktif={$total} | akan_diarsip={$akan}");

        if ($akan === 0) {
            $this->info('Tidak ada baris yang perlu diarsipkan.');
            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->info('[dry-run] tidak ada perubahan yang dilakukan.');
            return self::SUCCESS;
        }

        // 1) Salin ke arsip (satu statement) — verifikasi jumlah SEBELUM delete
        $sebelumArsip = DB::table('datapengujian_arsip')->count();
        DB::insert(
            'INSERT INTO datapengujian_arsip SELECT *, NOW() FROM datapengujian WHERE ' . $pred,
            $bind
        );
        $sesudahArsip = DB::table('datapengujian_arsip')->count();
        if ($sesudahArsip !== $sebelumArsip + $akan) {
            $this->error("MISMATCH: arsip {$sebelumArsip} -> {$sesudahArsip}, seharusnya +{$akan}. DELETE dibatalkan — tabel utama tidak berubah.");
            return self::FAILURE;
        }

        // 2) DELETE bertahap dari tabel utama
        $dihapus = 0;
        for ($i = 0; $i < 100; $i++) {
            $affected = DB::delete('DELETE FROM datapengujian WHERE ' . $pred . ' LIMIT 5000', $bind);
            $dihapus += $affected;
            if ($affected === 0) {
                break;
            }
        }

        // 3) Log traceback (activity_logs — tampil di menu Log Aktivitas)
        ActivityLog::create([
            'user_id'    => null,
            'user_name'  => 'SYSTEM (artisan)',
            'aksi'       => 'Arsip Data BLUE (otomatis)',
            'keterangan' => "Command data:arsip-datapengujian memindahkan {$dihapus} baris datapengujian "
                . "(tgluji sebelum {$cutoff}) ke datapengujian_arsip agar payload app BLUE tetap kecil. "
                . "Rollback: INSERT INTO datapengujian SELECT ... FROM datapengujian_arsip WHERE diarsipkan_pada batch tsb.",
            'ip_address' => '127.0.0.1',
        ]);

        $this->info("SELESAI: {$dihapus} baris diarsipkan | aktif sekarang=" . DB::table('datapengujian')->count()
            . ' | arsip=' . DB::table('datapengujian_arsip')->count());

        return self::SUCCESS;
    }
}