<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menu "Panggil & Cetak Antrian" (id 37) di bawah grup Jenis Layanan (10),
 * url /pendaftaran/antrian — halaman staff (auth) sesuai keputusan owner
 * 21 Des 2026: panggil & cetak hanya untuk login; alurnya kendaraan
 * didaftarkan dulu, baru cetak nomor antrian.
 *
 * Role yang punya menu Pendaftaran (11) otomatis ikut mendapat menu 37
 * (pivot role_menu + salin privileges "11" -> "37").
 * Menu lama 4/5/6 tetap nonaktif (migrasi 110100).
 */
return new class extends Migration
{
    public function up(): void
    {
        $src = DB::table('ms_menu')->where('id', 11)->first(); // Pendaftaran
        if (!$src) {
            return;
        }

        if (!DB::table('ms_menu')->where('id', 37)->exists()) {
            DB::table('ms_menu')->insert([
                'id'         => 37,
                'parent_id'  => 10,
                'name'       => 'Panggil & Cetak Antrian',
                'icon'       => $src->icon,
                'url'        => '/pendaftaran/antrian',
                'order'      => $src->order,
                'is_parent'  => 0,
                'active'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // role dengan menu 11 ikut mendapat 37
        $roleIds = DB::table('role_menu')->where('menu_id', 11)->pluck('role_id');
        foreach ($roleIds as $roleId) {
            $has = DB::table('role_menu')
                ->where('role_id', $roleId)->where('menu_id', 37)->exists();
            if (!$has) {
                DB::table('role_menu')->insert([
                    'role_id'    => $roleId,
                    'menu_id'    => 37,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // salin privileges menu 11 ke 37
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (isset($priv['11'])) {
                $priv['37'] = $priv['11'];
                DB::table('roles')->where('id', $role->id)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('role_menu')->where('menu_id', 37)->delete();
        DB::table('ms_menu')->where('id', 37)->delete();
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (isset($priv['37'])) {
                unset($priv['37']);
                DB::table('roles')->where('id', $role->id)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }
};
