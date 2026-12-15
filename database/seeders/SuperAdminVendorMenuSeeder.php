<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class SuperAdminVendorMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Seeder ini khusus untuk assign SEMUA menu ke role SuperAdmin dan Vendor.
     * Kedua role ini mendapatkan full access ke semua menu.
     */
    public function run(): void
    {
        $this->command->info("🚀 Starting SuperAdmin & Vendor Menu Assignment...\n");

        // Get all menu IDs
        $allMenuIds = Menu::all()->pluck('id')->toArray();
        
        if (empty($allMenuIds)) {
            $this->command->error("❌ Tidak ada menu ditemukan! Jalankan MenuSeeder terlebih dahulu:");
            $this->command->info("   php artisan db:seed --class=MenuSeeder\n");
            return;
        }

        $this->command->info("📋 Total menu available: " . count($allMenuIds));

        // ==========================================
        // 1. SUPER ADMIN - Full Access
        // ==========================================
        $superAdmin = Role::where('name', 'SuperAdmin')
            ->orWhere('name', 'Super Admin')
            ->orWhere('name', 'LIKE', '%superadmin%')
            ->orWhere('name', 'LIKE', '%super%admin%')
            ->first();

        if ($superAdmin) {
            DB::beginTransaction();
            try {
                // Sync all menus
                $superAdmin->menus()->sync($allMenuIds);
                DB::commit();
                
                $this->command->info("✅ SuperAdmin (ID: {$superAdmin->id}) - Assigned ALL {$count} menus", [
                    'count' => count($allMenuIds)
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                $this->command->error("❌ Error assigning menus to SuperAdmin: " . $e->getMessage());
            }
        } else {
            $this->command->warn("⚠️  Role 'SuperAdmin' tidak ditemukan. Membuat role baru...");
            
            try {
                $superAdmin = Role::create([
                    'name' => 'SuperAdmin',
                    'visible' => true,
                    'active' => true,
                ]);
                
                $superAdmin->menus()->sync($allMenuIds);
                
                $this->command->info("✅ SuperAdmin (ID: {$superAdmin->id}) - CREATED & Assigned ALL {$count} menus", [
                    'count' => count($allMenuIds)
                ]);
            } catch (\Exception $e) {
                $this->command->error("❌ Error creating SuperAdmin role: " . $e->getMessage());
            }
        }

        // ==========================================
        // 2. VENDOR - Full Access
        // ==========================================
        $vendor = Role::where('name', 'Vendor')
            ->orWhere('name', 'LIKE', '%vendor%')
            ->first();

        if ($vendor) {
            DB::beginTransaction();
            try {
                // Sync all menus
                $vendor->menus()->sync($allMenuIds);
                DB::commit();
                
                $this->command->info("✅ Vendor (ID: {$vendor->id}) - Assigned ALL {$count} menus", [
                    'count' => count($allMenuIds)
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                $this->command->error("❌ Error assigning menus to Vendor: " . $e->getMessage());
            }
        } else {
            $this->command->warn("⚠️  Role 'Vendor' tidak ditemukan. Membuat role baru...");
            
            try {
                $vendor = Role::create([
                    'name' => 'Vendor',
                    'visible' => true,
                    'active' => true,
                ]);
                
                $vendor->menus()->sync($allMenuIds);
                
                $this->command->info("✅ Vendor (ID: {$vendor->id}) - CREATED & Assigned ALL {$count} menus", [
                    'count' => count($allMenuIds)
                ]);
            } catch (\Exception $e) {
                $this->command->error("❌ Error creating Vendor role: " . $e->getMessage());
            }
        }

        // ==========================================
        // Summary
        // ==========================================
        $this->command->info("\n" . str_repeat("=", 60));
        $this->command->info("✅ SEEDER COMPLETED SUCCESSFULLY!");
        $this->command->info(str_repeat("=", 60));
        
        $this->command->table(
            ['Role', 'Status', 'Menu Count'],
            [
                ['SuperAdmin', $superAdmin ? '✓ Assigned' : '✗ Not Found', count($allMenuIds)],
                ['Vendor', $vendor ? '✓ Assigned' : '✗ Not Found', count($allMenuIds)],
            ]
        );

        $this->command->warn("\n📌 CATATAN PENTING:");
        $this->command->info("   • SuperAdmin & Vendor memiliki FULL ACCESS ke semua menu");
        $this->command->info("   • Total menu: " . count($allMenuIds));
        $this->command->info("   • Untuk role lain, gunakan RoleMenuSeeder atau assign manual");
        
        $superAdminId = $superAdmin ? $superAdmin->id : 1;
        $this->command->info("\n💡 Verifikasi assignment:");
        $this->command->info("   php artisan tinker");
        $this->command->info("   App\\Models\\Role::with('menus')->find({$superAdminId})->menus->count()");
        $this->command->info("");
    }
}
