<?php
// Grant FULL privileges to role 'vendor' (id 4): every menu x every privilege = true.
// Decision 15 Dec 2026: user requested "vendor bisa melakukan semuanya" (option a, incl. delete).
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$roleId = DB::table('roles')->where('name', 'vendor')->value('id');
if (!$roleId) { echo "ROLE vendor NOT FOUND\n"; exit(1); }

$menuIds = DB::table('ms_menu')->orderBy('id')->pluck('id');
$priv = [];
foreach ($menuIds as $m) {
    $priv[(string) $m] = ['view' => true, 'add' => true, 'edit' => true, 'delete' => true, 'export' => true];
}
DB::table('roles')->where('id', $roleId)->update([
    'privileges' => json_encode($priv),
    'updated_at' => now(),
]);
echo 'vendor privileges set: ' . count($priv) . ' menus x 5 privileges' . "\n";
echo 'check 12.edit=' . var_export((bool) json_decode(DB::table('roles')->where('id', $roleId)->value('privileges'), true)['12']['edit'], true) . "\n";
echo 'check 15.edit=' . var_export((bool) json_decode(DB::table('roles')->where('id', $roleId)->value('privileges'), true)['15']['edit'], true) . "\n";
echo 'check 29.delete=' . var_export((bool) json_decode(DB::table('roles')->where('id', $roleId)->value('privileges'), true)['29']['delete'], true) . "\n";
echo VENDOR_PRIV_DONE . "\n";
