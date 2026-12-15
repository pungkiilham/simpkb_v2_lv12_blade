<?php
// Create uat_ver (verifikator role) for the rekom-step test. Keeps uat_test (penguji) untouched.
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$pw = 'Uat#Migrasi2026!';
$roleId = DB::table('roles')->where('name', 'verifikator')->value('id');
if (!$roleId) { echo "ROLE NOT FOUND\n"; exit(1); }
DB::table('users')->where('username', 'uat_ver')->delete();
DB::table('users')->insert([
    'username' => 'uat_ver',
    'password' => Hash::make($pw),
    'nama_lengkap' => 'UAT Verifikator Migrasi',
    'role_id' => $roleId,
    'jabatan_id' => 1,
    'penguji_id' => null,
    'active' => '1',
    'created_at' => now(),
    'updated_at' => now(),
]);
echo "uat_ver created role_id=$roleId\n";
echo "VER_SETUP_DONE\n";
