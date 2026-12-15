<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataVarianTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path ke file JSON
        $jsonPath = base_path('.github/table-api-middle/DataVarianType.json');

        // Baca dan decode JSON
        $jsonData = json_decode(file_get_contents($jsonPath), true);

        // Cek apakah data berhasil dibaca
        if (!isset($jsonData['data'])) {
            $this->command->error('Data tidak ditemukan di file JSON');
            return;
        }

        // Hapus data lama (optional)
        DB::table('data_varian_types')->truncate();

        // Insert data batch untuk performa lebih baik (file sangat besar)
        $batchSize = 500;
        $batch = [];

        foreach ($jsonData['data'] as $varianType) {
            $batch[] = [
                'vehicle_varian_type_id' => $varianType['vehicle_varian_type_id'],
                'vehicle_brand_id' => $varianType['vehicle_brand_id'],
                'vehicle_varian_type_code' => $varianType['vehicle_varian_type_code'],
                'vehicle_varian_type_name' => $varianType['vehicle_varian_type_name'],
                'vehicle_varian_type_desc' => $varianType['vehicle_varian_type_desc'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Insert batch ketika mencapai batchSize
            if (count($batch) >= $batchSize) {
                DB::table('data_varian_types')->insert($batch);
                $batch = [];
            }
        }

        // Insert sisa data yang belum di-insert
        if (count($batch) > 0) {
            DB::table('data_varian_types')->insert($batch);
        }

        $this->command->info('Data varian types berhasil di-seed!');
    }
}
