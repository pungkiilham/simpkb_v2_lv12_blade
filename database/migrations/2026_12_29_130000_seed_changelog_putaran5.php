<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Seed entri changelog putaran 5 (29 Des 2026): fitur Rekom Langsung (vendor).
 * Idempoten per judul.
 */
return new class extends Migration
{
    private const JUDUL = 'Rekom Langsung — proses rekom dari kendaraan (khusus vendor)';

    public function up(): void
    {
        if (DB::table('update_logs')->where('judul', self::JUDUL)->exists()) {
            return;
        }
        DB::table('update_logs')->insert([
            'tanggal'   => '2026-12-29',
            'kategori'  => 'Fitur',
            'judul'     => self::JUDUL,
            'deskripsi' => 'Halaman baru di grup Jenis Layanan: proses rekomendasi Mutasi Keluar / Numpang Keluar LANGSUNG dari data kendaraan tanpa pendaftaran — cari kendaraan, form terisi otomatis (jenis layanan + area tujuan), "Cek Status" ke sistem kementrian (lookup), lalu "Proses Rekom" (insertexam). Setiap aksi tercatat di Log Aktivitas + tabel riwayat Rekom Langsung dan bisa diekspor Excel. Akses dikunci khusus role vendor.',
            'oleh'      => 'Tim Pengembang',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('update_logs')->where('judul', self::JUDUL)->delete();
    }
};