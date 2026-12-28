<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * fotomentah.pengujian_id (28 Des 2026) — kolom yang SUDAH diasumsikan alur
 * batal-verifikasi (PengujianController: FotoMentah::where('pengujian_id', ...)
 * ->delete()) tetapi tidak pernah ada di skema: setiap pembatalan hanya logged
 * WARNING "Unknown column 'pengujian_id'" dan foto mentah pengujian yang batal
 * tetap tertinggal di fotomentah (tabel yang dibaca app BLUE).
 *
 * Nullable: baris legacy (rescue blob Juni) = NULL — tidak pernah disentuh alur
 * batal. Mulai sekarang FotoMentah::store()/put() men-stempel uuid pengujian
 * terakhir (upsert per nouji = foto selalu milik pengujian terbaru).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('fotomentah', 'pengujian_id')) {
            Schema::table('fotomentah', function (Blueprint $table) {
                $table->string('pengujian_id', 36)->nullable()->index()->after('nouji');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('fotomentah', 'pengujian_id')) {
            Schema::table('fotomentah', function (Blueprint $table) {
                $table->dropColumn('pengujian_id');
            });
        }
    }
};