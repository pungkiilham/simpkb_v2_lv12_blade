<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CHECK USERS TABLE ===\n\n";

// Check all users
$users = DB::table('users')->select('id', 'name', 'email', 'username', 'role_id')->get();

echo "Total users: " . $users->count() . "\n\n";

// Check user 6 specifically
$user6 = DB::table('users')->where('id', 6)->first();

if ($user6) {
    echo "User ID 6:\n";
    foreach ($user6 as $key => $value) {
        echo "  - $key: " . ($value ?? 'NULL') . "\n";
    }
} else {
    echo "User ID 6 not found!\n";
}

echo "\n\n=== ALL USERS WITH NULL NAME ===\n\n";
$usersWithNullName = DB::table('users')->whereNull('name')->orWhere('name', '')->get();

foreach ($usersWithNullName as $user) {
    echo "User ID {$user->id}:\n";
    echo "  - username: " . ($user->username ?? 'NULL') . "\n";
    echo "  - email: " . ($user->email ?? 'NULL') . "\n";
    echo "  - name: " . ($user->name ?? 'NULL') . "\n";
    echo "\n";
}
