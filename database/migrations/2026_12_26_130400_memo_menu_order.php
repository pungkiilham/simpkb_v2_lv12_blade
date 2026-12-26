<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Posisi menu 41 "Memo Internal" tepat DI BAWAH Dashboard (permintaan owner
 * 26 Des 2026). Sebelumnya dibuat di bawah (order = max+1).
 *
 * - Top-level dgn order > Dashboard digeser +1 (urutan relatif antar menu
 *   lain TIDAK berubah — hanya bernomor ulang).
 * - Idempoten: skip bila memo sudah di posisi 2.
 * - Prod: migrasi ini jalan SETELAH 120100 (menu 41 dibuat di sana).
 * - down(): kembalikan memo ke paling bawah (pergeseran +1 menu lain tidak
 *   di-restore — urutan relatif tetap sama, hanya bernomor ulang).
 */
return new class extends Migration
{
    public function up(): void
    {
        $dash = DB::table('ms_menu')->where('name', 'Dashboard')->whereNull('parent_id')->first();
        if (!$dash || !DB::table('ms_menu')->where('id', 41)->exists()) {
            return;
        }
        // Idempoten: sudah di bawah dashboard → tidak ada yang digeser
        $memoOrder = (int) DB::table('ms_menu')->where('id', 41)->value('order');
        if ($memoOrder === (int) $dash->order + 1) {
            return;
        }
        // Geser top-level lain yang semula di antara dashboard & posisi memo lama (+1)
        DB::table('ms_menu')
            ->whereNull('parent_id')
            ->where('id', '!=', 41)
            ->where('order', '>', $dash->order)
            ->where('order', '<', $memoOrder)
            ->increment('order');
        // Memo tepat di bawah dashboard
        DB::table('ms_menu')->where('id', 41)->update([
            'order' => $dash->order + 1,
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Best-effort: memo kembali ke paling bawah (urutan relatif lain tidak berubah)
        $max = (int) DB::table('ms_menu')->whereNull('parent_id')->max('order');
        DB::table('ms_menu')->where('id', 41)->update(['order' => $max + 1, 'updated_at' => now()]);
    }
};
