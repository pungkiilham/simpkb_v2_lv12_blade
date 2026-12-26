<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Memo Internal rev-2 (26 Des 2026): penugasian MULTIPLE — pivot memo_users
 * (memo_id, user_id). Kolom tunggal memos.ditugaskan_ke di-drop setelah data
 * lamanya dimigrasikan (1 baris pivot per memo lama).
 * users.id = INT UNSIGNED → unsignedInteger + foreign() (pola aset; foreignId()
 * = bigint → FK 3780 incompatible).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('memo_users')) {
            Schema::create('memo_users', function (Blueprint $t) {
                $t->id();
                $t->unsignedInteger('memo_id');
                $t->unsignedInteger('user_id');
                $t->foreign('memo_id')->references('id')->on('memos')->cascadeOnDelete();
                $t->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                $t->timestamps();
                $t->unique(['memo_id', 'user_id']);
            });
        }

        // Migrasi data penugasan tunggal lama (bila ada)
        $rows = DB::table('memos')->whereNotNull('ditugaskan_ke')->get(['id', 'ditugaskan_ke']);
        foreach ($rows as $r) {
            $ada = DB::table('memo_users')
                ->where('memo_id', $r->id)->where('user_id', $r->ditugaskan_ke)->exists();
            if (!$ada) {
                DB::table('memo_users')->insert([
                    'memo_id' => $r->id,
                    'user_id' => $r->ditugaskan_ke,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Drop FK dulu baru kolom (MySQL 1828: kolom yg dipakai FK tidak bisa
        // langsung di-drop)
        Schema::table('memos', function (Blueprint $t) {
            if (Schema::hasColumn('memos', 'ditugaskan_ke')) {
                $t->dropForeign('memos_ditugaskan_ke_foreign');
                $t->dropColumn('ditugaskan_ke');
            }
        });
    }

    public function down(): void
    {
        Schema::table('memos', function (Blueprint $t) {
            if (!Schema::hasColumn('memos', 'ditugaskan_ke')) {
                $t->unsignedInteger('ditugaskan_ke')->nullable()->after('prioritas');
            }
        });
        // Backfill best-effort: user pertama per memo
        $pairs = DB::table('memo_users')
            ->select('memo_id', DB::raw('MIN(user_id) as user_id'))
            ->groupBy('memo_id')->get();
        foreach ($pairs as $p) {
            DB::table('memos')->where('id', $p->memo_id)->update(['ditugaskan_ke' => $p->user_id]);
        }
        Schema::table('memo_users', function (Blueprint $t) {
            // drop FK dulu (nama default Laravel) baru tabel
        });
        DB::statement('ALTER TABLE memo_users DROP FOREIGN KEY memo_users_memo_id_foreign');
        DB::statement('ALTER TABLE memo_users DROP FOREIGN KEY memo_users_user_id_foreign');
        Schema::dropIfExists('memo_users');
    }
};
