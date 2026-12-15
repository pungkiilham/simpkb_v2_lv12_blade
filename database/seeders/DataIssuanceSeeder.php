<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataIssuanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path ke file JSON
        $jsonPath = base_path('.github/table-api-middle/DataIssuance.json');

        // Baca dan decode JSON
        $jsonData = json_decode(file_get_contents($jsonPath), true);

        // Cek apakah data berhasil dibaca
        if (!isset($jsonData['data'])) {
            $this->command->error('Data tidak ditemukan di file JSON');
            return;
        }

        // Hapus data lama (optional)
        DB::table('DataIssuance')->truncate();

        // Insert data
        foreach ($jsonData['data'] as $issuance) {
            DB::table('DataIssuance')->insert([
                'issuance_id' => $issuance['issuance_id'],
                'issuance_code' => $issuance['issuance_code'],
                'issuance_name' => $issuance['issuance_name'],
                'issuance_desc' => $issuance['issuance_desc'] ?? null,
            ]);
        }

        $this->command->info('Data issuances berhasil di-seed!');
    }
}
