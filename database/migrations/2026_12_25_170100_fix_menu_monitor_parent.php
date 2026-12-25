<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Fix menu 40 (Monitor Server): role yang punya 40 tapi BELUM punya grup induk
 * 28 (Pengaturan) dibuatkan link role_menu-nya — tanpa induk, child yatim tidak
 * dirender Menu::getMenuTree (top-level difilter per role). Kasus nyata staging
 * 25 Des 2026: role 1 (admin) tidak punya 28 → menu 40 tak muncul di sidebar.
 * Idempotent: aman dijalankan ulang / di fresh install setelah 170000.
 */
return new class extends Migration
{
    public function up(): void
    {
        $roleIds = DB::table('role_menu')->where('menu_id', 40)->pluck('role_id');
        foreach ($roleIds as $roleId) {
            $hasParent = DB::table('role_menu')
                ->where('role_id', $roleId)->where('menu_id', 28)->exists();
            if (!$hasParent) {
                DB::table('role_menu')->insert([
                    'role_id' => $roleId,
                    'menu_id' => 28,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Hapus link induk 28 HANYA untuk role yang tidak punya child lain di bawah 28
        // (kembali ke pra-migrasi: role 1 memang tidak punya 28).
        $roleIds = DB::table('role_menu')->where('menu_id', 28)->pluck('role_id');
        foreach ($roleIds as $roleId) {
            $otherChildren = DB::table('ms_menu')
                ->where('parent_id', 28)
                ->whereIn('id', function ($q) use ($roleId) {
                    $q->select('menu_id')->from('role_menu')->where('role_id', $roleId);
                })
                ->where('id', '!=', 40)
                ->exists();
            if (!$otherChildren) {
                DB::table('role_menu')->where('role_id', $roleId)->where('menu_id', 28)->delete();
            }
        }
    }
};
