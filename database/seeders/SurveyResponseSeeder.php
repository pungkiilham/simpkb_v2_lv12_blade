<?php

namespace Database\Seeders;

use App\Models\SurveyResponse;
use Illuminate\Database\Seeder;

class SurveyResponseSeeder extends Seeder
{
    public function run(): void
    {
        $sampleData = [
            [
                'nama_lengkap' => 'Budi Santoso',
                'no_telepon' => '081234567890',
                'kecepatan_pelayanan' => 4,
                'keramahan_petugas' => 4,
                'kebersihan_fasilitas' => 3,
                'saran_masukan' => 'Pelayanan sudah sangat baik, pertahankan kualitas ini.',
            ],
            [
                'nama_lengkap' => 'Siti Nurhaliza',
                'no_telepon' => '085678901234',
                'kecepatan_pelayanan' => 3,
                'keramahan_petugas' => 4,
                'kebersihan_fasilitas' => 4,
                'saran_masukan' => 'Mohon ditingkatkan lagi kecepatan pelayanannya.',
            ],
            [
                'nama_lengkap' => 'Ahmad Rahman',
                'no_telepon' => null,
                'kecepatan_pelayanan' => 2,
                'keramahan_petugas' => 3,
                'kebersihan_fasilitas' => 2,
                'saran_masukan' => 'Perlu peningkatan dalam hal kebersihan dan kecepatan pelayanan.',
            ],
        ];

        foreach ($sampleData as $data) {
            SurveyResponse::create($data);
        }
    }
}