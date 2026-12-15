<?php
// UAT setup - run from /var/www/simpkb: php uat_setup.php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$pw = 'Uat#Migrasi2026!';
DB::table('users')->where('username', 'uat_test')->delete();

$admin = DB::table('users')->where('username', 'admin')->first();
$roleId = $admin->role_id ?? DB::table('roles')->orderBy('id')->value('id');
$jabId = $admin->jabatan_id ?? 1;

DB::table('users')->insert([
    'username' => 'uat_test',
    'password' => Hash::make($pw),
    'nama_lengkap' => 'UAT Tester Migrasi',
    'role_id' => $roleId,
    'jabatan_id' => $jabId,
    'penguji_id' => 1219,
    'active' => '1',
    'created_at' => now(),
    'updated_at' => now(),
]);

$jenis = DB::table('jenis_pengujians')->orderBy('id')->first();
$bap = DB::selectOne("SELECT p.id FROM pengujians p JOIN users u ON u.id = p.pic_verifikator WHERE p.pic_verifikator IS NOT NULL AND u.penguji_id IS NOT NULL ORDER BY p.created_at DESC LIMIT 1");
$kartu = DB::table('kendaraans')->value('id');

file_put_contents('/tmp/uat_env.sh',
    "JENIS_ID={$jenis->id}\nBAP_ID=" . ($bap->id ?? '') . "\nKARTU_ID={$kartu}\nUAT_PW='$pw'\n");

echo 'roles: ' . DB::table('roles')->get(['id', 'name'])->toJson() . "\n";
echo 'jenis_pengujians: ' . DB::table('jenis_pengujians')->get(['id', 'name'])->toJson() . "\n";
echo 'BAP_ID: ' . ($bap->id ?? 'NONE') . "\n";
echo "KARTU_ID: $kartu\n";
echo "uat user created (role $roleId, jabatan $jabId)\n";
echo "SETUP_DONE\n";