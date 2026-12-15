<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataSubVehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path ke file JSON
        $jsonPath = base_path('.github/table-api-middle/DataSubVehicle.json');

        // Baca dan decode JSON
        $jsonData = json_decode(file_get_contents($jsonPath), true);

        // Cek apakah data berhasil dibaca
        if (!isset($jsonData['data'])) {
            $this->command->error('Data tidak ditemukan di file JSON');
            return;
        }

        // Hapus data lama (optional)
        DB::table('DataSubVehicle')->truncate();

        // Insert data
        foreach ($jsonData['data'] as $subVehicle) {
            DB::table('DataSubVehicle')->insert([
                'vehicle_sub_id' => $subVehicle['vehicle_sub_id'],
                'vehicle_type_id' => $subVehicle['vehicle_type_id'],
                'vehicle_sub_code' => $subVehicle['vehicle_sub_code'],
                'vehicle_sub_name' => $subVehicle['vehicle_sub_name'],
                'vehicle_sub_desc' => $subVehicle['vehicle_sub_desc'] ?? null,
            ]);
        }

        $this->command->info('Data sub vehicles berhasil di-seed!');
    }
}
