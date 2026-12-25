<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Hapus menu 24 "Riwayat Layanan" (/riwayat) — 25 Des 2026.
 * Fungsinya per-kendaraan dipindah ke Master Data: Semua Kendaraan → tombol
 * "Riwayat Uji" (ikon jam cyan) → riwayat pengujian + hasil per kendaraan.
 * Route /riwayat, /riwayat/export, /lihatriwayat + RiwayatController + view
 * ikut dihapus (lihatriwayat = yatim tanpa referensi).
 * down(): restore best-effort baris original (tertangkap 25 Des 2026:
 * roles 1,2,3,5 = view-only; role 4 = penuh).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('role_menu')->where('menu_id', 24)->delete();
        DB::table('ms_menu')->where('id', 24)->delete();

        foreach (DB::table('roles')->get() as $role) {
            $priv = is_array($role->privileges)
                ? $role->privileges
                : (json_decode($role->privileges ?? '{}', true) ?: []);
            if (isset($priv['24'])) {
                unset($priv['24']);
                DB::table('roles')->where('id', $role->id)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        if (!DB::table('ms_menu')->where('id', 24)->exists()) {
            DB::table('ms_menu')->insert([
                'id' => 24,
                'parent_id' => 23,
                'name' => 'Riwayat Layanan',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />',
                'url' => '/riwayat',
                'order' => 1,
                'is_parent' => 0,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ([1, 2, 3, 4, 5] as $roleId) {
            if (DB::table('roles')->where('id', $roleId)->exists()
                && !DB::table('role_menu')->where('role_id', $roleId)->where('menu_id', 24)->exists()) {
                DB::table('role_menu')->insert([
                    'role_id' => $roleId,
                    'menu_id' => 24,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        foreach ([1, 2, 3, 4, 5] as $roleId) {
            $role = DB::table('roles')->where('id', $roleId)->first();
            if (!$role) continue;
            $priv = is_array($role->privileges)
                ? $role->privileges
                : (json_decode($role->privileges ?? '{}', true) ?: []);
            $priv['24'] = $roleId === 4
                ? ['view' => true, 'add' => true, 'edit' => true, 'delete' => true, 'export' => true]
                : ['view' => true, 'add' => false, 'edit' => false, 'delete' => false, 'export' => false];
            DB::table('roles')->where('id', $roleId)->update([
                'privileges' => json_encode($priv),
                'updated_at' => now(),
            ]);
        }
    }
};
