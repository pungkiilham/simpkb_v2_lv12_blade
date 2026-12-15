<?php
// UAT foto-test fixture: create test kendaraan/pendaftaran/pengujian (marker UAT-FOTO-TEST)
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$mark = 'UAT-FOTO-TEST-MESIN';
$k = DB::table('kendaraans')->where('nomor_mesin', $mark)->first();
if (!$k) {
    $kid = (string) Str::uuid();
    DB::table('kendaraans')->insert([
        'id' => $kid, 'nomor_kendaraan' => 'UATFOT01', 'nomor_mesin' => $mark,
        'nomor_uji' => 'UAT-UJI-FOTO', 'nama_pemilik' => 'UAT FOTO TEST',
        'created_at' => now(), 'updated_at' => now(),
    ]);
    $pid = (string) Str::uuid();
    DB::table('pendaftarans')->insert([
        'id' => $pid, 'kendaraan_id' => $kid, 'status_pendaftaran' => 1, 'active' => 1,
        'created_at' => now(), 'updated_at' => now(),
    ]);
    $pgid = (string) Str::uuid();
    DB::table('pengujians')->insert([
        'id' => $pgid, 'kendaraan_id' => $kid, 'pendaftaran_id' => $pid, 'active' => 1,
        'created_at' => now(), 'updated_at' => now(),
    ]);
} else {
    $kid = $k->id;
    $pid = DB::table('pendaftarans')->where('kendaraan_id', $kid)->value('id');
    $pgid = DB::table('pengujians')->where('pendaftaran_id', $pid)->value('id');
}
file_put_contents('/tmp/foto_env.sh', "PGID=$pgid\n");
echo "PENGUJIAN_ID=$pgid\n";
echo "FIXTURE_DONE\n";