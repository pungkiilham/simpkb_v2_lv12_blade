<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menu 43 "Rekom Langsung" (29 Des 2026) — child grup Jenis Layanan (menu 10),
 * order 7. KHUSUS VENDOR:
 * - role_menu: HANYA role 4 (vendor).
 * - privileges['43']: hanya role 4 (view/add/edit/export = true).
 * - Middleware menuPrivilege di-bypass admin/superadmin → controller memasang
 *   HARD GUARD role_id === 4 (lihat RekomLangsungController::guardVendor).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('ms_menu')->where('id', 43)->exists()) {
            DB::table('ms_menu')->insert([
                'id' => 43,
                'parent_id' => 10,
                'name' => 'Rekom Langsung',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />',
                'url' => '/rekom-langung',
                'order' => 7,
                'is_parent' => 0,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // HANYA role 4 (vendor) yang mendapat menu ini
        $ada = DB::table('role_menu')->where('role_id', 4)->where('menu_id', 43)->exists();
        if (!$ada) {
            DB::table('role_menu')->insert([
                'role_id' => 4,
                'menu_id' => 43,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Privileges: hanya role 4
        $role4 = DB::table('roles')->where('id', 4)->first();
        if ($role4) {
            $priv = json_decode($role4->privileges ?? '{}', true) ?: [];
            if (!isset($priv['43'])) {
                $priv['43'] = ['view' => true, 'add' => true, 'edit' => true, 'delete' => false, 'export' => true];
                DB::table('roles')->where('id', 4)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('role_menu')->where('menu_id', 43)->delete();
        DB::table('ms_menu')->where('id', 43)->delete();
        $role4 = DB::table('roles')->where('id', 4)->first();
        if ($role4) {
            $priv = json_decode($role4->privileges ?? '{}', true) ?: [];
            if (isset($priv['43'])) {
                unset($priv['43']);
                DB::table('roles')->where('id', 4)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }
};