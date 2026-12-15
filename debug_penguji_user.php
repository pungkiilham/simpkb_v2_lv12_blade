<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pengujian;
use App\Models\User;

$id = '5f009739-c5f4-48f9-bb72-79a5418357c6';

echo "=== DEBUG PENGUJI USERS ===\n\n";

$pengujian = Pengujian::find($id);

if (!$pengujian) {
    echo "Record not found!\n";
    exit;
}

echo "Pengujian ID: {$pengujian->id}\n";
echo "\nDistinct Penguji IDs: " . json_encode($pengujian->distinct_penguji) . "\n\n";

$pengujiIds = $pengujian->distinct_penguji;
$pengujiUsers = User::whereIn('id', $pengujiIds)->get();

echo "Penguji Users Count: " . $pengujiUsers->count() . "\n\n";

foreach ($pengujiUsers as $index => $user) {
    echo "User #{$index}:\n";
    echo "  - ID: {$user->id}\n";
    echo "  - Name: " . ($user->name ?? 'NULL') . "\n";
    echo "  - Email: " . ($user->email ?? 'NULL') . "\n";
    echo "  - Role ID: " . ($user->role_id ?? 'NULL') . "\n";
    
    // Load role
    $user->load('role');
    echo "  - Role Name: " . ($user->role->name ?? 'NULL') . "\n";
    echo "\n";
}

// Check sorted users
echo "\n=== SORTED PENGUJI USERS ===\n\n";

$sortedPengujiUsers = collect();
if (is_array($pengujian->persetujuan_penguji) && count($pengujian->persetujuan_penguji) > 0) {
    $sortedApprovals = $pengujian->persetujuan_penguji;
    ksort($sortedApprovals);

    foreach ($sortedApprovals as $key => $data) {
        echo "Approval Key: $key\n";
        echo "  - User ID in approval: " . ($data['user_id'] ?? 'NULL') . "\n";
        
        $user = $pengujiUsers->firstWhere('id', $data['user_id']);
        if ($user) {
            echo "  - User found: {$user->name}\n";
            $sortedPengujiUsers->push($user);
        } else {
            echo "  - User NOT FOUND!\n";
        }
        echo "\n";
    }
}

echo "Sorted Penguji Users Count: " . $sortedPengujiUsers->count() . "\n";
