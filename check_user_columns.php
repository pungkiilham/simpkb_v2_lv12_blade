<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "=== CHECK USERS TABLE COLUMNS ===\n\n";

$columns = Schema::getColumnListing('users');

echo "Columns in users table:\n";
foreach ($columns as $column) {
    echo "  - $column\n";
}

echo "\n\n=== Sample User Data (User ID 6) ===\n\n";
$user = DB::table('users')->where('id', 6)->first();

if ($user) {
    foreach ($user as $key => $value) {
        echo "$key: " . ($value ?? 'NULL') . "\n";
    }
}
