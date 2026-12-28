<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Seed 2 entri changelog putaran 4 (28 Des 2026) — perbaikan pre-existing:
 * (1) crash audit log "Array to string conversion" saat approval pengujian,
 * (2) cleanup foto mentah gagal saat batal verifikasi (kolom pengujian_id).
 * Idempoten per judul.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $entries = [
            [
                'tanggal'   => '2026-12-28',
                'kategori'  => 'Perbaikan',
                'judul'     => 'Log Aktivitas tidak lagi gagal saat approval pengujian',
                'deskripsi' => 'Perbaikan crash "Array to string conversion": nilai array (persetujuan penguji / hasil lastexam Kemenhub) kini dicatat sebagai teks JSON yang bisa dibaca, dan observer audit dilindungi try-catch — kegagalan pencatatan log tidak akan lagi menggagalkan verifikasi/approval.',
                'oleh'      => 'Tim Pengembang',
            ],
            [
                'tanggal'   => '2026-12-28',
                'kategori'  => 'Perbaikan',
                'judul'     => 'Cleanup foto mentah saat batal verifikasi',
                'deskripsi' => 'Tabel fotomentah kini punya kolom pengujian_id (distempel saat sinkron foto) — alur batal verifikasi akhirnya benar-benar menghapus foto mentah pengujian yang dibatalkan (sebelumnya gagal diam-diam karena kolom tidak ada, foto basi tertinggal di tabel yang dibaca app BLUE).',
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
            'Log Aktivitas tidak lagi gagal saat approval pengujian',
            'Cleanup foto mentah saat batal verifikasi',
        ])->delete();
    }
};