<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Grant privilege penuh (view/add/edit/delete/export) untuk role VENDOR (id 4)
 * pada menu Manajemen Aset (32-36) — keputusan owner 21 Des 2026:
 * "buat akun vendor bisa semua" di modul aset.
 */
return new class extends Migration
{
    public function up(): void
    {
        $full = ['view' => true, 'add' => true, 'edit' => true, 'delete' => true, 'export' => true];
        foreach (DB::table('roles')->where('id', 4)->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            foreach ([32, 33, 34, 35, 36] as $menuId) {
                $priv[(string) $menuId] = $full;
            }
            DB::table('roles')->where('id', $role->id)->update([
                'privileges' => json_encode($priv), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $view = ['view' => true, 'add' => false, 'edit' => false, 'delete' => false, 'export' => false];
        foreach (DB::table('roles')->where('id', 4)->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            foreach ([32, 33, 34, 35, 36] as $menuId) {
                $priv[(string) $menuId] = $view;
            }
            DB::table('roles')->where('id', $role->id)->update([
                'privileges' => json_encode($priv), 'updated_at' => now(),
            ]);
        }
    }
};
