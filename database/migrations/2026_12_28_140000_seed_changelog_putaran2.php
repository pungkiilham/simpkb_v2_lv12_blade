<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Seed 2 entri changelog tambahan (28 Des 2026 — putaran 2):
 * tombol Ekspor Excel + auto-arsip harian. Idempoten per judul
 * (migration 130000 seed awal hanya jalan jika tabel kosong).
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $entries = [
            [
                'tanggal'   => '2026-12-28',
                'kategori'  => 'Fitur',
                'judul'     => 'Ekspor Log Perubahan (Excel)',
                'deskripsi' => 'Kartu Log Perubahan Sistem di Halaman Vendor sekarang punya tombol "Ekspor Excel" — mengunduh seluruh riwayat perubahan (.xlsx) untuk kebutuhan laporan/audit.',
                'oleh'      => 'Tim Pengembang',
            ],
            [
                'tanggal'   => '2026-12-28',
                'kategori'  => 'Pemeliharaan',
                'judul'     => 'Auto-arsip harian — tabel BLUE dijaga tetap ringan',
                'deskripsi' => 'Jadwal pemindahan data lama datapengujian diubah dari bulanan menjadi HARIAN (03:35 WIB, retensi 1 bulan). Tabel yang diakses app BLUE selalu berukuran kecil (~17-28 MB) sehingga load tetap cepat. Data lama tetap aman di datapengujian_arsip (menu Laporan > History BLUE). Backup DB lengkap sudah otomatis tiap hari pukul 02:30.',
                'oleh'      => 'Tim Pengembang',
            ],
        ];

        foreach ($entries as $e) {
            $ada = DB::table('update_logs')->where('judul', $e['judul'])->exists();
            if (!$ada) {
                DB::table('update_logs')->insert($e + ['created_at' => $now, 'updated_at' => $now]);
            }
        }
    }

    public function down(): void
    {
        DB::table('update_logs')->whereIn('judul', [
            'Ekspor Log Perubahan (Excel)',
            'Auto-arsip harian — tabel BLUE dijaga tetap ringan',
        ])->delete();
    }
};