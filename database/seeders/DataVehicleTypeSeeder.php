<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataVehicleTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path ke file JSON
        $jsonPath = base_path('.github/table-api-middle/DataVehicleType.json');

        // Baca dan decode JSON
        $jsonData = json_decode(file_get_contents($jsonPath), true);

        // Cek apakah data berhasil dibaca
        if (!isset($jsonData['data'])) {
            $this->command->error('Data tidak ditemukan di file JSON');
            return;
        }

        // Hapus data lama (optional)
        DB::table('DataVehicleType')->truncate();

        // Insert data
        foreach ($jsonData['data'] as $vehicleType) {
            DB::table('DataVehicleType')->insert([
                'vehicle_type_id' => $vehicleType['vehicle_type_id'],
                'vehicle_type_code' => $vehicleType['vehicle_type_code'],
                'vehicle_type_name' => $vehicleType['vehicle_type_name'],
                'vehicle_type_desc' => $vehicleType['vehicle_type_desc'] ?? null,
            ]);
        }

        $this->command->info('Data vehicle types berhasil di-seed!');
    }
}
