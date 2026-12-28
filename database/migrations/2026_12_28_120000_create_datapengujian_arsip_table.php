<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Tabel datapengujian_arsip (28 Des 2026) — tempat arsip baris lama datapengujian.
 *
 * Konteks: aplikasi BLUE (desktop kementrian) membaca datapengujian via koneksi
 * MySQL langsung port 3306 dengan `SELECT * ... LIMIT 1000` — kolom blob foto
 * (fotodepansmall dkk.) membuat payload ~99 MB per load dan app BLUE stuck
 * loading. Fix Fase-1 (28 Des 2026, manual di prod): baris dengan tgluji sebelum
 * 2026-12-01 dipindah ke tabel ini + kolom pelacak `diarsipkan_pada`.
 *
 * Migration ini IDMPOTEN — di prod tabel sudah ada (dibuat manual saat Fase-1),
 * jadi CREATE IF NOT EXISTS + cek kolom bersyarat. Di server lain (staging)
 * migration inilah yang membuat tabelnya.
 *
 * down(): sengaja no-op — JANGAN pernah menghapus data arsip otomatis
 * (data arsip = jaring pengaman rollback fix BLUE).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE TABLE IF NOT EXISTS datapengujian_arsip LIKE datapengujian');

        $ada = DB::selectOne(
            'SELECT COUNT(*) AS n FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            [DB::getDatabaseName(), 'datapengujian_arsip', 'diarsipkan_pada']
        );

        if ((int) ($ada->n ?? 0) === 0) {
            DB::statement(
                'ALTER TABLE datapengujian_arsip
                 ADD COLUMN diarsipkan_pada DATETIME NULL,
                 ADD INDEX idx_diarsipkan (diarsipkan_pada)'
            );
        }
    }

    public function down(): void
    {
        // No-op by design: datapengujian_arsip berisi data arsip (rollback fix BLUE).
    }
};