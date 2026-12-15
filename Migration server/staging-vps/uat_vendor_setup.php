<?php
// Create uat_vendor (role vendor) for verification. Does NOT touch real users' passwords.
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$pw = 'Uat#Migrasi2026!';
$roleId = DB::table('roles')->where('name', 'vendor')->value('id');
DB::table('users')->where('username', 'uat_vendor')->delete();
DB::table('users')->insert([
    'username' => 'uat_vendor',
    'password' => Hash::make($pw),
    'nama_lengkap' => 'UAT Vendor Migrasi',
    'role_id' => $roleId,
    'jabatan_id' => 1,
    'penguji_id' => null,
    'active' => '1',
    'created_at' => now(),
    'updated_at' => now(),
]);
echo "uat_vendor created (role vendor id $roleId)\n";
echo VERUSER_DONE . "\n";
