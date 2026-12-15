<?php
// UAT cleanup v2 - removes all UAT-* test artifacts (kendaraan, pendaftaran,
// queue, pengujian, datapengujian, fotomentah, spesifikasi/kemampuan/sumbu,
// sertifikasi, uploaded photo dirs, uat user)
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$ks = DB::table('kendaraans')
    ->where('nomor_mesin', 'like', 'UAT-%')
    ->orWhere('nomor_uji', 'like', 'UAT-UJI%')
    ->pluck('id');
echo 'kendaraan: ' . $ks->count() . "\n";
if ($ks->isNotEmpty()) {
    $pgIds = DB::table('pengujians')->whereIn('kendaraan_id', $ks)->pluck('id');
    // remove uploaded photo dirs
    $base = __DIR__ . '/storage/app/public/pengujian_photos';
    $rm = 0;
    foreach ($pgIds as $pid) {
        $d = $base . '/' . $pid;
        if (is_dir($d)) {
            exec('rm -rf ' . escapeshellarg($d));
            $rm++;
        }
    }
    echo "photo dirs removed: $rm\n";
    $p = DB::table('pendaftarans')->whereIn('kendaraan_id', $ks)->pluck('id');
    echo 'pendaftarans: ' . $p->count() . "\n";
    foreach (['queues', 'antrians'] as $t) {
        try {
            echo "$t deleted: " . DB::table($t)->whereIn('pendaftaran_id', $p)->delete() . "\n";
        } catch (\Throwable $e) {
            echo "$t skip\n";
        }
    }
    echo 'pengujians deleted: ' . DB::table('pengujians')->whereIn('id', $pgIds)->delete() . "\n";
    echo 'pendaftarans deleted: ' . DB::table('pendaftarans')->whereIn('id', $p)->delete() . "\n";
    foreach (['spesifikasi_kendaraans', 'kemampuan_kendaraans', 'uraian_sumbu_kendaraans', 'sertifikasi_kendaraans'] as $t) {
        echo "$t deleted: " . DB::table($t)->whereIn('kendaraan_id', $ks)->delete() . "\n";
    }
    echo 'kendaraans deleted: ' . DB::table('kendaraans')->whereIn('id', $ks)->delete() . "\n";
}
$nuji = DB::table('pengujians')->where('pendaftaran_id', '!=', null)->pluck('id'); // noop keep
echo 'datapengujian deleted: ' . DB::table('datapengujian')->where('nouji', 'like', 'UAT-UJI%')->delete() . "\n";
echo 'fotomentah deleted: ' . DB::table('fotomentah')->where('nouji', 'like', 'UAT-UJI%')->delete() . "\n";
echo 'uat user deleted: ' . DB::table('users')->where('username', 'uat_test')->delete() . "\n";
$left = DB::table('kendaraans')->where('nomor_mesin', 'like', 'UAT-%')->count()
    + DB::table('users')->where('username', 'uat_test')->count()
    + DB::table('fotomentah')->where('nouji', 'like', 'UAT-UJI%')->count();
echo "leftover: $left\n";
echo "CLEANUP_DONE\n";