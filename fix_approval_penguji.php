<?php

/**
 * Script untuk memperbaiki persetujuan_penguji yang kosong pada record pengujian
 * Script ini akan initialize approval status untuk semua record yang belum punya approval data
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pengujian;
use Illuminate\Support\Facades\DB;

echo "Starting fix for persetujuan_penguji...\n";
echo "=========================================\n\n";

// Get all pengujian records yang punya penguji tapi belum ada persetujuan_penguji
$pengujians = Pengujian::whereNotNull('pic_pra_uji')
    ->orWhereNotNull('pic_uji_emisi')
    ->orWhereNotNull('pic_uji_pit_lift')
    ->orWhereNotNull('pic_uji_lampu')
    ->orWhereNotNull('pic_uji_rem')
    ->orWhereNotNull('pic_uji_kuncup')
    ->orWhereNotNull('pic_uji_speedo')
    ->get();

echo "Found " . $pengujians->count() . " pengujian records with penguji assigned.\n\n";

$fixed = 0;
$skipped = 0;

foreach ($pengujians as $pengujian) {
    // Check if persetujuan_penguji is empty or null
    if (empty($pengujian->persetujuan_penguji)) {
        echo "Processing Pengujian ID: {$pengujian->id}\n";
        
        // Get distinct penguji
        $pengujiIds = $pengujian->distinct_penguji;
        
        if (count($pengujiIds) > 0) {
            echo "  - Found " . count($pengujiIds) . " distinct penguji: " . implode(', ', $pengujiIds) . "\n";
            
            // Initialize approval status
            $pengujian->initializeApprovalStatus();
            $pengujian->refresh();
            
            echo "  - ✓ Approval status initialized\n";
            echo "  - Data: " . json_encode($pengujian->persetujuan_penguji) . "\n\n";
            $fixed++;
        } else {
            echo "  - ⚠ No penguji found, skipping\n\n";
            $skipped++;
        }
    } else {
        $skipped++;
    }
}

echo "\n=========================================\n";
echo "Fix completed!\n";
echo "Fixed: $fixed records\n";
echo "Skipped: $skipped records (already has approval data or no penguji)\n";
