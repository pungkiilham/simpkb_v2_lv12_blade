<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Aktifkan kembali menu 4 "Display Antrian" (/antrian) — keputusan owner
 * 22 Des 2026: halaman Status Pengujian (/dashboardantrian) dan Layar TV
 * (/antrian) dipisah lagi menjadi 2 halaman publik (tanpa login), seperti
 * sebelumnya. Menu 5/6 (Cetak/Panggil Antrian) tetap nonaktif — fiturnya
 * hidup di kolom aksi List Pendaftaran.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('ms_menu')->where('id', 4)->update([
            'active' => 1,
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('ms_menu')->where('id', 4)->update([
            'active' => 0,
            'updated_at' => now(),
        ]);
    }
};
