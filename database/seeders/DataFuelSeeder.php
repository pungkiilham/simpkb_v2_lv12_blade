<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataFuelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path ke file JSON
        $jsonPath = base_path('.github/table-api-middle/DataFuel.json');

        // Baca dan decode JSON
        $jsonData = json_decode(file_get_contents($jsonPath), true);

        // Cek apakah data berhasil dibaca
        if (!isset($jsonData['data'])) {
            $this->command->error('Data tidak ditemukan di file JSON');
            return;
        }

        // Hapus data lama (optional)
        DB::table('DataFuel')->truncate();

        // Insert data
        foreach ($jsonData['data'] as $fuel) {
            DB::table('DataFuel')->insert([
                'fuel_id' => $fuel['fuel_id'],
                'fuel_name' => $fuel['fuel_name'],
                'fuel_desc' => $fuel['fuel_desc'] ?? null,
            ]);
        }

        $this->command->info('Data fuels berhasil di-seed!');
    }
}
