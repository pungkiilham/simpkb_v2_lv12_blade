<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Memo Internal rev-2 (26 Des 2026, permintaan owner):
 * - Prioritas 3 level: normal | penting | urgent (menggantikan penting|kritis).
 *   Data lama 'kritis' → 'urgent'. Default kolom → 'normal'.
 * Tabel memos BELUM ada di prod (fitur masih staging-only) — migrasi ini aman
 * dijalankan berurutan setelah 120000/120100.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('memos')->where('prioritas', 'kritis')->update(['prioritas' => 'urgent']);
        DB::statement("ALTER TABLE memos MODIFY prioritas VARCHAR(20) NOT NULL DEFAULT 'normal'");
    }

    public function down(): void
    {
        DB::table('memos')->where('prioritas', 'urgent')->update(['prioritas' => 'kritis']);
        DB::statement("ALTER TABLE memos MODIFY prioritas VARCHAR(20) NOT NULL DEFAULT 'penting'");
    }
};
