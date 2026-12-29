<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Rekom Langsung rev-3 (29 Des 2026): CEK STATUS + riwayat + ekspor terbuka
 * untuk SEMUA role; KIRIM REKOM tetap vendor-only (hard guard role_id===4 di
 * controller + privileges non-vendor TANPA add/edit).
 *
 * - role_menu: tambah (1 admin, 2 penguji, 3 verifikator, 5 superadmin) utk
 *   menu 43 — sidebar MenuComposer berbasis role_menu utk semua role.
 * - roles.privileges['43'] non-vendor: view+export true, add/edit/delete false.
 *   Role 4 (vendor) TIDAK disentuh (sudah view/add/edit/export dari 120000).
 * - Seed changelog putaran 7. Idempoten semua.
 */
return new class extends Migration
{
    private const JUDUL = 'Rekom Langsung — Cek Status terbuka untuk semua role';

    public function up(): void
    {
        foreach ([1, 2, 3, 5] as $roleId) {
            $ada = DB::table('role_menu')->where('role_id', $roleId)->where('menu_id', 43)->exists();
            if (!$ada) {
                DB::table('role_menu')->insert([
                    'role_id'    => $roleId,
                    'menu_id'    => 43,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $role = DB::table('roles')->where('id', $roleId)->first();
            if ($role) {
                $priv = json_decode($role->privileges ?? '{}', true) ?: [];
                if (!isset($priv['43'])) {
                    $priv['43'] = [
                        'view'   => true,
                        'add'    => false,
                        'edit'   => false,
                        'delete' => false,
                        'export' => true,
                    ];
                    DB::table('roles')->where('id', $roleId)->update([
                        'privileges' => json_encode($priv),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        if (DB::table('update_logs')->where('judul', self::JUDUL)->exists()) {
            return;
        }
        DB::table('update_logs')->insert([
            'tanggal'   => '2026-12-29',
            'kategori'  => 'Peningkatan',
            'judul'     => self::JUDUL,
            'deskripsi' => 'Menu Rekom Langsung kini terlihat oleh semua role (admin, penguji, verifikator, vendor, superadmin). Cek Status (read-only), filter riwayat, dan ekspor Excel tersedia untuk semua role tersebut. Kirim Rekom (insertexam ke kementrian) TETAP khusus vendor — role lain diarahkan memakai alur Pendaftaran (card Kirim Rekom otomatis disable + guard 403 di server).',
            'oleh'      => 'Tim Pengembang',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('role_menu')->where('menu_id', 43)->whereIn('role_id', [1, 2, 3, 5])->delete();
        foreach ([1, 2, 3, 5] as $roleId) {
            $role = DB::table('roles')->where('id', $roleId)->first();
            if ($role) {
                $priv = json_decode($role->privileges ?? '{}', true) ?: [];
                if (isset($priv['43'])) {
                    unset($priv['43']);
                    DB::table('roles')->where('id', $roleId)->update([
                        'privileges' => json_encode($priv),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
        DB::table('update_logs')->where('judul', self::JUDUL)->delete();
    }
};