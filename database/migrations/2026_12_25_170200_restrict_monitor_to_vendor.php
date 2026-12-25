<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Revisi keputusan owner 25 Des 2026: Monitor Server (menu 40) HANYA untuk
 * vendor (role 4). Cabut menu 40 + privileges['40'] dari role lain, dan bersihkan
 * grup induk 28 (Pengaturan) dari role yang tidak lagi punya child apa pun di
 * bawahnya (kondisi akibat 170100 grant induk ke role 1 — role 1 sebelumnya
 * tidak punya 28). Idempotent.
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1) Cabut menu 40 + privilege dari semua role kecuali 4 (vendor)
        $revoked = DB::table('role_menu')->where('menu_id', 40)->where('role_id', '!=', 4)->pluck('role_id');
        DB::table('role_menu')->where('menu_id', 40)->where('role_id', '!=', 4)->delete();

        foreach ($revoked as $roleId) {
            $role = DB::table('roles')->where('id', $roleId)->first();
            if (!$role) continue;
            $priv = is_array($role->privileges) ? $role->privileges : (json_decode($role->privileges ?? '{}', true) ?: []);
            if (isset($priv['40'])) {
                unset($priv['40']);
                DB::table('roles')->where('id', $roleId)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }

        // 2) Bersihkan induk 28 dari role yang tak punya child tersisa di bawahnya
        $parents = DB::table('role_menu')->where('menu_id', 28)->pluck('role_id');
        foreach ($parents as $roleId) {
            $hasOtherChild = DB::table('ms_menu')
                ->where('parent_id', 28)
                ->whereIn('id', function ($q) use ($roleId) {
                    $q->select('menu_id')->from('role_menu')->where('role_id', $roleId);
                })
                ->where('id', '!=', 40)
                ->exists();
            if (!$hasOtherChild) {
                DB::table('role_menu')->where('role_id', $roleId)->where('menu_id', 28)->delete();
            }
        }
    }

    public function down(): void
    {
        // Kembalikan ke kondisi pra-revisi: menu 40 untuk role 1, 4, 5
        foreach ([1, 4, 5] as $roleId) {
            if (!DB::table('roles')->where('id', $roleId)->exists()) continue;
            $has = DB::table('role_menu')->where('role_id', $roleId)->where('menu_id', 40)->exists();
            if (!$has) {
                DB::table('role_menu')->insert([
                    'role_id' => $roleId, 'menu_id' => 40,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            $role = DB::table('roles')->where('id', $roleId)->first();
            $priv = is_array($role->privileges) ? $role->privileges : (json_decode($role->privileges ?? '{}', true) ?: []);
            if (!isset($priv['40'])) {
                $priv['40'] = ['view' => true, 'add' => false, 'edit' => false, 'delete' => false, 'export' => false];
                DB::table('roles')->where('id', $roleId)->update(['privileges' => json_encode($priv), 'updated_at' => now()]);
            }
        }
        // induk 28 untuk role pemegang 40 (pola 170100)
        foreach (DB::table('role_menu')->where('menu_id', 40)->pluck('role_id') as $roleId) {
            $has = DB::table('role_menu')->where('role_id', $roleId)->where('menu_id', 28)->exists();
            if (!$has) {
                DB::table('role_menu')->insert([
                    'role_id' => $roleId, 'menu_id' => 28,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }
};
