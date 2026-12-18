<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Index fotomentah.nouji — lookup FotoMentah::store/put dan SyncFotoMentahJob.
 * Tanpa index ini, SELECT ... WHERE nouji=? menjadi full scan tabel BLOB 350MB+
 * (45-82 detik per verifikasi; kasus & bukti: LAPORAN_VERIFIKASI_LEMBAT_2026-12-18.md).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasIndex('fotomentah', 'idx_fotomentah_nouji')) {
            Schema::table('fotomentah', function (Blueprint $table) {
                $table->index('nouji', 'idx_fotomentah_nouji');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex('fotomentah', 'idx_fotomentah_nouji')) {
            Schema::table('fotomentah', function (Blueprint $table) {
                $table->dropIndex('idx_fotomentah_nouji');
            });
        }
    }
};
