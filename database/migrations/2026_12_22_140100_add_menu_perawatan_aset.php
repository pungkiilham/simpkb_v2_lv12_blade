<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menu 39 "Perawatan Aset" (grup Manajemen Aset 32) — url
 * /manajemen-aset/perawatan. Role yang punya menu 33 (Aset Tidak Habis
 * Pakai) otomatis ikut mendapat 39 + salinan privileges (pola sama dgn
 * migrasi menu 37 dulu: pivot role_menu + roles.privileges JSON).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('ms_menu')->where('id', 39)->exists()) {
            $ikon = DB::table('ms_menu')->where('id', 33)->value('icon');
            $order = (int) DB::table('ms_menu')->where('id', 36)->value('order') + 1;
            DB::table('ms_menu')->insert([
                'id' => 39,
                'parent_id' => 32,
                'name' => 'Perawatan Aset',
                'icon' => $ikon,
                'url' => '/manajemen-aset/perawatan',
                'order' => $order,
                'is_parent' => 0,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $roleIds = DB::table('role_menu')->where('menu_id', 33)->pluck('role_id');
        foreach ($roleIds as $roleId) {
            $has = DB::table('role_menu')
                ->where('role_id', $roleId)->where('menu_id', 39)->exists();
            if (!$has) {
                DB::table('role_menu')->insert([
                    'role_id' => $roleId,
                    'menu_id' => 39,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (isset($priv['39'])) {
                continue;
            }
            if (isset($priv['33'])) {
                $priv['39'] = $priv['33'];
                DB::table('roles')->where('id', $role->id)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('role_menu')->where('menu_id', 39)->delete();
        DB::table('ms_menu')->where('id', 39)->delete();
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (isset($priv['39'])) {
                unset($priv['39']);
                DB::table('roles')->where('id', $role->id)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }
};
