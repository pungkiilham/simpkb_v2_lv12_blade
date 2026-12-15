<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path ke file JSON
        $jsonPath = base_path('.github/table-api-middle/DataBrand.json');

        // Baca dan decode JSON
        $jsonData = json_decode(file_get_contents($jsonPath), true);

        // Cek apakah data berhasil dibaca
        if (!isset($jsonData['data'])) {
            $this->command->error('Data tidak ditemukan di file JSON');
            return;
        }

        // Hapus data lama (optional)
        DB::table('DataBrand')->truncate();

        // Insert data
        foreach ($jsonData['data'] as $brand) {
            DB::table('DataBrand')->insert([
                'vehicle_brand_id' => $brand['vehicle_brand_id'],
                'vehicle_brand_code' => $brand['vehicle_brand_code'],
                'vehicle_brand_name' => $brand['vehicle_brand_name'],
                'vehicle_brand_desc' => $brand['vehicle_brand_desc'] ?? null,
            ]);
        }

        $this->command->info('Data brands berhasil di-seed!');
    }
}
