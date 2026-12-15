<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path ke file JSON
        $jsonPath = base_path('.github/table-api-middle/DataArea.json');

        // Baca dan decode JSON
        $jsonData = json_decode(file_get_contents($jsonPath), true);

        // Cek apakah data berhasil dibaca
        if (!isset($jsonData['data'])) {
            $this->command->error('Data tidak ditemukan di file JSON');
            return;
        }

        // Hapus data lama (optional)
        DB::table('DataArea')->truncate();

        // Insert data
        foreach ($jsonData['data'] as $area) {
            DB::table('DataArea')->insert([
                'area_id' => $area['area_id'],
                'area_code' => $area['area_code'] ?? null,
                'area_name' => $area['area_name'],
                'area_address' => $area['area_address'] ?? null,
                'area_email' => $area['area_email'] ?? null,
                'area_pic' => $area['area_pic'] ?? null,
                'area_telp' => $area['area_telp'] ?? null,
                'area_active' => $area['area_active'] ?? true,
                'area_logo_active' => $area['area_logo_active'] ?? null,
                'logo' => $area['logo'] ?? null,
                'logo_gray' => $area['logo_gray'] ?? null,
            ]);
        }

        $this->command->info('Data areas berhasil di-seed!');
    }
}
