<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataKelasJalanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path ke file JSON
        $jsonPath = base_path('.github/table-api-middle/DataKlsJln.json');

        // Baca dan decode JSON
        $jsonData = json_decode(file_get_contents($jsonPath), true);

        // Cek apakah data berhasil dibaca
        if (!isset($jsonData['data'])) {
            $this->command->error('Data tidak ditemukan di file JSON');
            return;
        }

        // Hapus data lama (optional)
        DB::table('DataKlsJln')->truncate();

        // Insert data
        foreach ($jsonData['data'] as $kelasJalan) {
            DB::table('DataKlsJln')->insert([
                'kelasjalan_id' => $kelasJalan['kelasjalan_id'],
                'kelasjalan_code' => $kelasJalan['kelasjalan_code'],
                'kelasjalan_name' => $kelasJalan['kelasjalan_name'],
                'kelasjalan_desc' => $kelasJalan['kelasjalan_desc'] ?? null,
                'muatan_sumbu_terberat' => $kelasJalan['muatan_sumbu_terberat'] ?? null,
                'vehicle_length' => $kelasJalan['vehicle_length'] ?? null,
                'vehicle_height' => $kelasJalan['vehicle_height'] ?? null,
                'vehicle_width' => $kelasJalan['vehicle_width'] ?? null,
            ]);
        }

        $this->command->info('Data kelas jalans berhasil di-seed!');
    }
}
