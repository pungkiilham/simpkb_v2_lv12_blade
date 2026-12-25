<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menu 40 "Monitor Server" (grup Pengaturan 28, sibling "Halaman Vendor" 31) —
 * halaman monitor resource server (CPU/RAM/disk/MySQL/opcache/queue), read-only.
 * KEPUTUSAN OWNER 25 Des 2026 (revisi): HANYA role 4 (vendor) yang melihat —
 * role lain tidak perlu. (Grant awal [1,4,5] dicabut oleh migrasi 170200.)
 * Privilege: view saja (monitor bukan modul CRUD).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('ms_menu')->where('id', 40)->exists()) {
            DB::table('ms_menu')->insert([
                'id' => 40,
                'parent_id' => 28,
                'name' => 'Monitor Server',
                // heroicons outline "cpu-chip" (format = inner SVG paths, dibungkus <svg> oleh sidebar)
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />',
                'url' => '/monitor-server',
                'order' => 4,
                'is_parent' => 0,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ([4] as $roleId) {
            $has = DB::table('role_menu')
                ->where('role_id', $roleId)->where('menu_id', 40)->exists();
            if (!$has && DB::table('roles')->where('id', $roleId)->exists()) {
                DB::table('role_menu')->insert([
                    'role_id' => $roleId,
                    'menu_id' => 40,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        foreach ([4] as $roleId) {
            $role = DB::table('roles')->where('id', $roleId)->first();
            if (!$role) continue;
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (!isset($priv['40'])) {
                $priv['40'] = [
                    'view' => true,
                    'add' => false,
                    'edit' => false,
                    'delete' => false,
                    'export' => false,
                ];
                DB::table('roles')->where('id', $roleId)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('role_menu')->where('menu_id', 40)->delete();
        DB::table('ms_menu')->where('id', 40)->delete();
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (isset($priv['40'])) {
                unset($priv['40']);
                DB::table('roles')->where('id', $role->id)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }
};
