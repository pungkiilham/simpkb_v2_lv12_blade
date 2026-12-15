<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Menu;

class RoleMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Seeder ini memberikan contoh bagaimana assign menu ke role.
     * Sesuaikan dengan kebutuhan role yang ada di sistem.
     */
    public function run(): void
    {
        // Contoh 1: Admin - Full Access (semua menu)
        $admin = Role::where('name', 'Admin')->orWhere('name', 'LIKE', '%admin%')->first();
        if ($admin) {
            $allMenuIds = Menu::all()->pluck('id');
            $admin->menus()->sync($allMenuIds);
            $this->command->info("✓ Assigned all menus to Admin role");
        }

        // Contoh 2: Petugas - Limited Access
        $petugas = Role::where('name', 'Petugas')->orWhere('name', 'LIKE', '%petugas%')->first();
        if ($petugas) {
            $menuNames = [
                'Dashboard',
                'Antrian Kendaraan', 'Dashboard Antrian', 'Display Antrian', 'Cetak Antrian', 'Panggil Antrian',
                'Master Data', 'Semua Kendaraan', 'Tambah Kendaraan',
                'Jenis Layanan', 'Pendaftaran', 'Pengujian',
                'IKM', 'Pengajuan IKM',
            ];
            $menuIds = Menu::whereIn('name', $menuNames)->pluck('id');
            $petugas->menus()->sync($menuIds);
            $this->command->info("✓ Assigned limited menus to Petugas role");
        }

        // Contoh 3: Kepala Dinas - Reports & Dashboard Only
        $kadis = Role::where('name', 'Kepala Dinas')
                    ->orWhere('name', 'LIKE', '%kepala%dinas%')
                    ->orWhere('name', 'LIKE', '%kadis%')
                    ->first();
        if ($kadis) {
            $menuNames = [
                'Dashboard',
                'Laporan', 'Riwayat Layanan', 'Laporan Pelayanan', 'Laporan IKM', 'Log Aktivitas',
                'IKM', 'Laporan IKM',
            ];
            $menuIds = Menu::whereIn('name', $menuNames)->pluck('id');
            $kadis->menus()->sync($menuIds);
            $this->command->info("✓ Assigned report menus to Kepala Dinas role");
        }

        // Contoh 4: Operator - Pendaftaran & Antrian
        $operator = Role::where('name', 'Operator')->orWhere('name', 'LIKE', '%operator%')->first();
        if ($operator) {
            $menuNames = [
                'Dashboard',
                'Antrian Kendaraan', 'Dashboard Antrian', 'Display Antrian', 'Cetak Antrian',
                'Master Data', 'Semua Kendaraan',
                'Jenis Layanan', 'Pendaftaran',
            ];
            $menuIds = Menu::whereIn('name', $menuNames)->pluck('id');
            $operator->menus()->sync($menuIds);
            $this->command->info("✓ Assigned operator menus to Operator role");
        }

        // Contoh 5: Penguji - Pengujian Only
        $penguji = Role::where('name', 'Penguji')->orWhere('name', 'LIKE', '%penguji%')->first();
        if ($penguji) {
            $menuNames = [
                'Dashboard',
                'Antrian Kendaraan', 'Display Antrian',
                'Master Data', 'Semua Kendaraan',
                'Jenis Layanan', 'Pengujian', 'Numpang Keluar', 'Mutasi', 'Perubahan', 'Cetak Ulang',
                'IKM', 'Pengajuan IKM',
            ];
            $menuIds = Menu::whereIn('name', $menuNames)->pluck('id');
            $penguji->menus()->sync($menuIds);
            $this->command->info("✓ Assigned testing menus to Penguji role");
        }

        $this->command->warn("\n⚠ PENTING:");
        $this->command->warn("Seeder ini hanya contoh. Sesuaikan dengan role yang ada di database Anda.");
        $this->command->warn("Gunakan command berikut untuk assign menu secara manual:");
        $this->command->info("\n  php artisan tinker");
        $this->command->info("  \$role = App\\Models\\Role::find(1);");
        $this->command->info("  \$menuIds = [1, 2, 3, 4]; // ID menu yang ingin di-assign");
        $this->command->info("  \$role->menus()->sync(\$menuIds);\n");
    }
}
