<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Seed entri changelog putaran 3 (28 Des 2026): History BLUE dapat dilihat
 * semua role + tombol Ekspor Excel + tombol detail per baris (popup modal).
 * Idempoten per judul.
 */
return new class extends Migration
{
    private const JUDUL = 'History BLUE: semua role + Ekspor Excel + detail per baris';

    public function up(): void
    {
        if (DB::table('update_logs')->where('judul', self::JUDUL)->exists()) {
            return;
        }
        DB::table('update_logs')->insert([
            'tanggal'   => '2026-12-28',
            'kategori'  => 'Fitur',
            'judul'     => self::JUDUL,
            'deskripsi' => 'Menu Laporan > History BLUE kini dapat dilihat semua role. Ditambah tombol "Ekspor Excel" (mengunduh data sesuai filter aktif) dan ikon mata per baris untuk melihat detail data lengkap lewat popup modal (kolom metadata saja, tanpa foto).',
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