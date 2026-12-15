<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataVarianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path ke file JSON
        $jsonPath = base_path('.github/table-api-middle/DataVarian.json');

        // Baca dan decode JSON
        $jsonData = json_decode(file_get_contents($jsonPath), true);

        // Cek apakah data berhasil dibaca
        if (!isset($jsonData['data'])) {
            $this->command->error('Data tidak ditemukan di file JSON');
            return;
        }

        // Hapus data lama (optional)
        DB::table('data_varians')->truncate();

        // Insert data batch untuk performa lebih baik (file sangat besar)
        $batchSize = 500;
        $batch = [];

        foreach ($jsonData['data'] as $varian) {
            $batch[] = [
                'vehicle_varian_id' => $varian['vehicle_varian_id'],
                'vehicle_varian_type_id' => $varian['vehicle_varian_type_id'],
                'vehicle_varian_code' => $varian['vehicle_varian_code'],
                'vehicle_varian_name' => $varian['vehicle_varian_name'],
                'vehicle_varian_desc' => $varian['vehicle_varian_desc'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Insert batch ketika mencapai batchSize
            if (count($batch) >= $batchSize) {
                DB::table('data_varians')->insert($batch);
                $batch = [];
            }
        }

        // Insert sisa data yang belum di-insert
        if (count($batch) > 0) {
            DB::table('data_varians')->insert($batch);
        }

        $this->command->info('Data varians berhasil di-seed!');
    }
}
