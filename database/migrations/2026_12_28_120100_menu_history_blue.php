<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menu 42 "History BLUE" (28 Des 2026) — child grup Laporan (menu 23),
 * urutan 5 (setelah Log Aktivitas), ikon archive heroicons.
 *
 * Halaman READ-ONLY: gabungan datapengujian (aktif, dibaca app BLUE) +
 * datapengujian_arsip (baris lama yang diarsipkan saat fix payload BLUE).
 *
 * - role_menu: SEMUA role.
 * - privileges['42']: view=true untuk SEMUA role, add/edit/delete/export=false
 *   (tidak ada operasi tulis di halaman ini — rollback arsip via SQL/artisan).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('ms_menu')->where('id', 42)->exists()) {
            DB::table('ms_menu')->insert([
                'id' => 42,
                'parent_id' => 23,
                'name' => 'History BLUE',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-.867 12.142A2 2 0 0117.138 21H7.262a2 2 0 01-1.995-1.858L4 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />',
                'url' => '/history-blue',
                'order' => 5,
                'is_parent' => 0,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Semua role mendapat menu 42 di sidebar
        foreach (DB::table('roles')->pluck('id') as $roleId) {
            $ada = DB::table('role_menu')
                ->where('role_id', $roleId)->where('menu_id', 42)->exists();
            if (!$ada) {
                DB::table('role_menu')->insert([
                    'role_id' => $roleId,
                    'menu_id' => 42,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Privileges: read-only untuk semua role
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (isset($priv['42'])) {
                continue;
            }
            $priv['42'] = ['view' => true, 'add' => false, 'edit' => false, 'delete' => false, 'export' => false];
            DB::table('roles')->where('id', $role->id)->update([
                'privileges' => json_encode($priv),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('role_menu')->where('menu_id', 42)->delete();
        DB::table('ms_menu')->where('id', 42)->delete();
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (isset($priv['42'])) {
                unset($priv['42']);
                DB::table('roles')->where('id', $role->id)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }
};