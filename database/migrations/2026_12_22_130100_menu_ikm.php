<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menu IKM (keputusan owner 22 Des 2026):
 * - Menu 18 "Pengajuan IKM" → "Formulir IKM".
 * - Menu baru 38 "Hasil IKM" (/ikm/hasil, child grup IKM 17) — dashboard
 *   skor kepuasan; privilege disalin dari menu 26 (Laporan IKM) bila ada,
 *   selain itu dari 19 (Pengaturan IKM).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('ms_menu')->where('id', 18)->update([
            'name' => 'Formulir IKM',
            'updated_at' => now(),
        ]);

        if (!DB::table('ms_menu')->where('id', 38)->exists()) {
            $ikon = DB::table('ms_menu')->where('id', 26)->value('icon')
                ?? DB::table('ms_menu')->where('id', 19)->value('icon');
            $order = (int) DB::table('ms_menu')->where('id', 19)->value('order') + 1;
            DB::table('ms_menu')->insert([
                'id' => 38,
                'parent_id' => 17,
                'name' => 'Hasil IKM',
                'icon' => $ikon,
                'url' => '/ikm/hasil',
                'order' => $order,
                'is_parent' => 0,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Role yang punya menu IKM (18/19) ikut mendapat 38
        $roleIds = DB::table('role_menu')->whereIn('menu_id', [18, 19])->pluck('role_id')->unique();
        foreach ($roleIds as $roleId) {
            $has = DB::table('role_menu')
                ->where('role_id', $roleId)->where('menu_id', 38)->exists();
            if (!$has) {
                DB::table('role_menu')->insert([
                    'role_id' => $roleId,
                    'menu_id' => 38,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Salin privileges: dari '26' (Laporan IKM) bila ada, selain itu '19'
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (isset($priv['38'])) {
                continue;
            }
            $sumber = $priv['26'] ?? $priv['19'] ?? null;
            if ($sumber !== null) {
                $priv['38'] = $sumber;
                DB::table('roles')->where('id', $role->id)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('role_menu')->where('menu_id', 38)->delete();
        DB::table('ms_menu')->where('id', 38)->delete();
        DB::table('ms_menu')->where('id', 18)->update([
            'name' => 'Pengajuan IKM',
            'updated_at' => now(),
        ]);
        foreach (DB::table('roles')->get() as $role) {
            $priv = json_decode($role->privileges ?? '{}', true) ?: [];
            if (isset($priv['38'])) {
                unset($priv['38']);
                DB::table('roles')->where('id', $role->id)->update([
                    'privileges' => json_encode($priv),
                    'updated_at' => now(),
                ]);
            }
        }
    }
};
