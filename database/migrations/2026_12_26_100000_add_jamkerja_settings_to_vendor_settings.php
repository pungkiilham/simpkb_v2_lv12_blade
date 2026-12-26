<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Setting Jam Kerja & Auto-logout pindah ke DB (Vendor Settings) — 26 Des 2026.
 * Sebelumnya di config/jamkerja.php via .env. Nilai default = perilaku lama:
 * normal 06:00–17:00 setiap hari, masa sesi malam 60 menit.
 * config/jamkerja.php tetap jadi fallback + sumber 'kecuali_role'.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_settings', function (Blueprint $table) {
            $table->boolean('jam_kerja_aktif')->default(true)->after('last_global_sync_at');
            $table->json('hari_kerja')->nullable()->after('jam_kerja_aktif');   // null = semua hari; isi: 0=Minggu..6=Sabtu
            $table->string('jam_kerja_mulai', 5)->default('06:00')->after('hari_kerja');
            $table->string('jam_kerja_selesai', 5)->default('17:00')->after('jam_kerja_mulai');
            $table->integer('masa_sesi')->default(60)->after('jam_kerja_selesai'); // menit, sesi di luar jam kerja
        });
    }

    public function down(): void
    {
        Schema::table('vendor_settings', function (Blueprint $table) {
            $table->dropColumn([
                'jam_kerja_aktif', 'hari_kerja', 'jam_kerja_mulai', 'jam_kerja_selesai', 'masa_sesi',
            ]);
        });
    }
};
