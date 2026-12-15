<?php

/**
 * Script untuk sync approval status pada data pengujian yang sudah ada
 * 
 * Script ini akan:
 * 1. Mencari pengujian yang memiliki lebih dari 1 penguji
 * 2. Memeriksa apakah jumlah approval card sesuai dengan jumlah penguji
 * 3. Menambahkan penguji yang belum ada di approval status
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pengujian;
use Illuminate\Support\Facades\Log;

echo "=== Sync Approval Status untuk Pengujian ===\n\n";

// Ambil semua pengujian
$pengujians = Pengujian::all();
$totalFixed = 0;
$totalChecked = 0;

foreach ($pengujians as $pengujian) {
    $totalChecked++;
    
    // Ambil distinct penguji
    $pengujiIds = $pengujian->distinct_penguji;
    $countPenguji = count($pengujiIds);
    
    if ($countPenguji == 0) {
        continue; // Skip jika tidak ada penguji
    }
    
    // Hitung jumlah approval cards
    $approvalStatus = $pengujian->persetujuan_penguji ?? [];
    $countApprovals = count($approvalStatus);
    
    // Jika jumlah tidak sama, perlu sync
    if ($countPenguji != $countApprovals) {
        echo "Pengujian ID: {$pengujian->id}\n";
        echo "  - Jumlah Penguji: {$countPenguji}\n";
        echo "  - Jumlah Approval Cards: {$countApprovals}\n";
        echo "  - Penguji IDs: " . implode(', ', $pengujiIds) . "\n";
        
        // Sync approval status
        if (empty($approvalStatus)) {
            echo "  - Action: Initialize approval status\n";
            $pengujian->initializeApprovalStatus();
        } else {
            echo "  - Action: Sync approval status\n";
            $pengujian->syncApprovalStatus();
        }
        
        $pengujian->refresh();
        $newCount = count($pengujian->persetujuan_penguji ?? []);
        echo "  - Jumlah Approval Cards setelah sync: {$newCount}\n";
        echo "  ✓ FIXED\n\n";
        
        $totalFixed++;
    }
}

echo "\n=== Summary ===\n";
echo "Total Pengujian Diperiksa: {$totalChecked}\n";
echo "Total Pengujian Diperbaiki: {$totalFixed}\n";
echo "\nSelesai!\n";
