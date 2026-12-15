<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JenisPengujianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $now = Carbon::now();

        DB::table('jenis_pengujians')->insert([
            ['name' => 'Baru',          'group' => 'PENGUJIAN',     'loket_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Berkala',       'group' => 'PENGUJIAN',     'loket_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Numpang Masuk', 'group' => 'PENGUJIAN',     'loket_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Mutasi Masuk',  'group' => 'MUTASI',        'loket_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Numpang Keluar','group' => 'NUMPANG_KELUAR','loket_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Mutasi Keluar', 'group' => 'MUTASI',        'loket_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Ubah Sifat',    'group' => 'PERUBAHAN',     'loket_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Ubah Bentuk',   'group' => 'PERUBAHAN',     'loket_id' => 2, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
