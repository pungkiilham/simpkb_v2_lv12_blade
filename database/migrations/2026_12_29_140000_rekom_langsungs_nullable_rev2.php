<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Rekom Langsung rev-2 (29 Des 2026): mengikuti "Dokumentasi API BLUe Middle" —
 * form CEK STATUS (prefix lastexam, dok 2.13) hanya butuh nouji, sehingga
 * jenis_pengujian_id & area_code_tujuan jadi NULLABLE (diisi hanya oleh aksi
 * KIRIM / insertexam, dok 2.14). Kendaraan juga opsional — vendor dapat
 * mengetik no uji LANGSUNG (mode manual, tanpa kendaraan).
 * Idempoten (MODIFY definisi sama diulang).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rekom_langsungs')) {
            return;
        }
        DB::statement(
            'ALTER TABLE rekom_langsungs
             MODIFY kendaraan_id VARCHAR(36) NULL,
             MODIFY jenis_pengujian_id INT UNSIGNED NULL,
             MODIFY area_code_tujuan VARCHAR(20) NULL'
        );
    }

    public function down(): void
    {
        // Tidak dikembalikan — nullable adalah desain rev-2 (form cek tanpa jenis/area).
    }
};