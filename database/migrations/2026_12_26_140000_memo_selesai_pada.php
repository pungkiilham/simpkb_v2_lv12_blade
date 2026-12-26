<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Memo Internal rev-3 (26 Des 2026, owner approved "tandai selesai"):
 * kolom selesai_pada — memo yang ditandai selesai TIDAK lagi dihitung
 * "Terlambat" (badge status jadi "Selesai"; kartu ringkasan & filter ikut).
 * Toggle bolak-balik (tandai / batalkan) via role boleh edit menu 41.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memos', function (Blueprint $t) {
            if (!Schema::hasColumn('memos', 'selesai_pada')) {
                $t->timestamp('selesai_pada')->nullable()->after('due_date');
                $t->index('selesai_pada');
            }
        });
    }

    public function down(): void
    {
        Schema::table('memos', function (Blueprint $t) {
            if (Schema::hasColumn('memos', 'selesai_pada')) {
                $t->dropColumn('selesai_pada');
            }
        });
    }
};
