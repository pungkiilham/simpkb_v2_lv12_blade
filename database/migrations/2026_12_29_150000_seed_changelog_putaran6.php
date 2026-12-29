<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Seed entri changelog putaran 6 (29 Des 2026): Rekom Langsung rev-2 —
 * dua form sesuai "Dokumentasi API BLUe Middle". Idempoten per judul.
 */
return new class extends Migration
{
    private const JUDUL = 'Rekom Langsung rev-2 — dua form sesuai dokumentasi API';

    public function up(): void
    {
        if (DB::table('update_logs')->where('judul', self::JUDUL)->exists()) {
            return;
        }
        DB::table('update_logs')->insert([
            'tanggal'   => '2026-12-29',
            'kategori'  => 'Peningkatan',
            'judul'     => self::JUDUL,
            'deskripsi' => 'Rekom Langsung disesuaikan dengan dokumentasi API BLUe Middle: form CEK STATUS (API CEK DATA PENERBITAN TERAKHIR — param hanya nomor uji, read-only) dan form KIRIM REKOM (API SEND DATA NUMPANG UJI KELUAR / MUTASI KELUAR — nomor uji + status penerbitan 5/6 + area tujuan) kini DUA form independen. Nomor uji dapat diketik manual (mode Input Manual) atau terisi dari kendaraan; status penerbitan = dropdown; area tujuan = dropdown dengan pencarian; response API mentah (status/code/message/data) ditampilkan setelah kirim/cek.',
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