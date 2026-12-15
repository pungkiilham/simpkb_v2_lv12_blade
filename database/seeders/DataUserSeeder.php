<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path ke file JSON
        $jsonPath = base_path('.github/table-api-middle/DataUser.json');

        // Baca dan decode JSON
        $jsonData = json_decode(file_get_contents($jsonPath), true);

        // Cek apakah data berhasil dibaca
        if (!isset($jsonData['data'])) {
            $this->command->error('Data tidak ditemukan di file JSON');
            return;
        }

        // Hapus data lama (optional)
        DB::table('DataUser')->truncate();

        // Insert data
        foreach ($jsonData['data'] as $user) {
            DB::table('DataUser')->insert([
                'user_id' => $user['user_id'],
                'job_type_id' => $user['job_type_id'] ?? null,
                'job_type_code' => $user['job_type_code'] ?? null,
                'job_type_name' => $user['job_type_name'] ?? null,
                'job_id' => $user['job_id'] ?? null,
                'job_code' => $user['job_code'] ?? null,
                'job_name' => $user['job_name'] ?? null,
                'identity_number' => $user['identity_number'] ?? null,
                'full_name' => $user['full_name'],
                'pangkat' => $user['pangkat'] ?? null,
                'email' => $user['email'] ?? null,
                'phone_number' => $user['phone_number'] ?? null,
                'address' => $user['address'] ?? null,
                'sign_active' => $user['sign_active'] ?? null,
                'sign1' => $user['sign1'] ?? null,
                'sign2' => $user['sign2'] ?? null,
                'sign3' => $user['sign3'] ?? null,
                'job_active' => $user['job_active'] ?? null,
            ]);
        }

        $this->command->info('Data users berhasil di-seed!');
    }
}
