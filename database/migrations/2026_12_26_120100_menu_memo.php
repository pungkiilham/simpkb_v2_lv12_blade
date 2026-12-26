<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menu 41 "Memo Internal" (26 Des 2026) — top-level, ikon dokumen bergaris.
 *
 * - role_menu: SEMUA role (view-only bagi penguji/role 2).
 * - privileges['41']: role 1 (admin), 3 (verifikator), 4 (vendor), 5 (superadmin)
 *   = view/add/edit/delete; role lain = view saja. Admin/superadmin tetap di-bypass
 *   middleware EnsureMenuPrivilege, tapi privileges tetap diisi supaya tombol UI
 *   (@menuPrivilege di Blade — directive TIDAK bypass) terlihat.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('ms_menu')->where('id', 41)->exists()) {
            $order = (int) DB::table('ms_menu')->max('order') + 1;
            DB::table('ms_menu')->insert([
                'id' => 41,
                'parent_id' => null,
                'name' => 'Memo Internal',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />',
                'url' => '/memo',
                'order' => $order,
                'is_parent' => 0,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Semua role mendapat menu 41 di sidebar
        foreach (DB::table('roles')->pluck('id') as $roleId) {
            $ada = DB::table('role_menu')
                ->where('role_id', $roleId)->where('menu_id', 41)->exists();
            if (!$ada) {
                DB::table('role_menu')->insert([
                    'role_id' => $roleId,
                    'menu_id' => 41,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Privileges: CRUD = role 1/3/4/5; selain itu view-only
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (isset($priv['41'])) {
                continue;
            }
            $crud = in_array((int) $role->id, [1, 3, 4, 5], true);
            $priv['41'] = $crud
                ? ['view' => true, 'add' => true, 'edit' => true, 'delete' => true, 'export' => false]
                : ['view' => true, 'add' => false, 'edit' => false, 'delete' => false, 'export' => false];
            DB::table('roles')->where('id', $role->id)->update([
                'privileges' => json_encode($priv),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('role_menu')->where('menu_id', 41)->delete();
        DB::table('ms_menu')->where('id', 41)->delete();
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (isset($priv['41'])) {
                unset($priv['41']);
                DB::table('roles')->where('id', $role->id)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }
};
