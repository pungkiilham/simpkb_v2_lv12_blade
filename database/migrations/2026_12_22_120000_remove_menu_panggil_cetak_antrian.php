<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Cop rollback menu 37 "Panggil & Cetak Antrian" (migrasi 110200).
 * Keputusan owner 22 Des 2026: fitur panggil & cetak TIDAK jadi halaman
 * terpisah — hidup di KOLOM AKSI List Pendaftaran (per baris: Cetak No
 * Antrian + Panggil; nomor mengikuti urutan/id pendaftaran).
 * Menu 37 dihapus bersih (baris menu + pivot role_menu + privileges JSON).
 */
return new class extends Migration
{
    public function up(): void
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

    public function down(): void
    {
        // kembalikan menu 37 bila down (jarang diperlukan)
        $src = DB::table('ms_menu')->where('id', 11)->first();
        if ($src && !DB::table('ms_menu')->where('id', 37)->exists()) {
            DB::table('ms_menu')->insert([
                'id' => 37, 'parent_id' => 10,
                'name' => 'Panggil & Cetak Antrian',
                'icon' => $src->icon, 'url' => '/pendaftaran/antrian',
                'order' => $src->order, 'is_parent' => 0, 'active' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }
};
