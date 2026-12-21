<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menu "Manajemen Aset" (id 32-36) + grant role_menu semua role +
 * privileges JSON: admin/superadmin penuh, role lain view-only.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('ms_menu')->where('id', 32)->exists()) {
            return;
        }

        $boxIcon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />';
        $cubeIcon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4v10l8 4 8-4V7z" />';
        $arrowIcon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />';
        $archiveIcon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />';
        $now = now();

        $rows = [
            ['id' => 32, 'parent_id' => null, 'name' => 'Manajemen Aset', 'icon' => $boxIcon, 'url' => null, 'order' => 90, 'is_parent' => 1],
            ['id' => 33, 'parent_id' => 32, 'name' => 'Aset Tidak Habis Pakai', 'icon' => $cubeIcon, 'url' => '/manajemen-aset/aset', 'order' => 91, 'is_parent' => 0],
            ['id' => 34, 'parent_id' => 32, 'name' => 'Barang Habis Pakai', 'icon' => $cubeIcon, 'url' => '/manajemen-aset/consumable', 'order' => 92, 'is_parent' => 0],
            ['id' => 35, 'parent_id' => 32, 'name' => 'Mutasi Stok', 'icon' => $arrowIcon, 'url' => '/manajemen-aset/mutasi', 'order' => 93, 'is_parent' => 0],
            ['id' => 36, 'parent_id' => 32, 'name' => 'Archive & Riwayat', 'icon' => $archiveIcon, 'url' => '/manajemen-aset/archive', 'order' => 94, 'is_parent' => 0],
        ];
        foreach ($rows as &$r) {
            $r['active'] = 1;
            $r['created_at'] = $now;
            $r['updated_at'] = $now;
        }
        DB::table('ms_menu')->insert($rows);

        foreach ([1, 2, 3, 4, 5] as $roleId) {
            foreach ([32, 33, 34, 35, 36] as $menuId) {
                DB::table('role_menu')->insert([
                    'role_id' => $roleId, 'menu_id' => $menuId,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }

        $full = ['view' => true, 'add' => true, 'edit' => true, 'delete' => true, 'export' => true];
        $view = ['view' => true, 'add' => false, 'edit' => false, 'delete' => false, 'export' => false];
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            $write = in_array((int) $role->id, [1, 5], true);
            foreach ([32, 33, 34, 35, 36] as $menuId) {
                $priv[(string) $menuId] = $write ? $full : $view;
            }
            DB::table('roles')->where('id', $role->id)->update([
                'privileges' => json_encode($priv), 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('role_menu')->whereIn('menu_id', [32, 33, 34, 35, 36])->delete();
        DB::table('ms_menu')->whereIn('id', [32, 33, 34, 35, 36])->delete();
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            foreach ([32, 33, 34, 35, 36] as $menuId) {
                unset($priv[(string) $menuId]);
            }
            DB::table('roles')->where('id', $role->id)->update(['privileges' => json_encode($priv)]);
        }
    }
};
