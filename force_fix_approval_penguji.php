<?php

/**
 * Script untuk force re-initialize persetujuan_penguji pada semua record pengujian
 * Script ini akan re-initialize approval status bahkan jika sudah ada data
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pengujian;
use Illuminate\Support\Facades\DB;

echo "Starting FORCE re-initialization for persetujuan_penguji...\n";
echo "=========================================\n\n";

// Get all pengujian records yang punya penguji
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
    // Get distinct penguji
    $pengujiIds = $pengujian->distinct_penguji;
    
    if (count($pengujiIds) > 0) {
        // Check if current approval data matches actual penguji
        $needsUpdate = false;
        
        if (empty($pengujian->persetujuan_penguji)) {
            $needsUpdate = true;
            $reason = "empty approval data";
        } else {
            // Extract user IDs from persetujuan_penguji
            $approvalUserIds = [];
            foreach ($pengujian->persetujuan_penguji as $data) {
                if (isset($data['user_id'])) {
                    $approvalUserIds[] = $data['user_id'];
                }
            }
            
            sort($pengujiIds);
            sort($approvalUserIds);
            
            // Compare if user IDs match
            if ($pengujiIds !== $approvalUserIds) {
                $needsUpdate = true;
                $reason = "mismatch - actual: " . json_encode($pengujiIds) . ", stored: " . json_encode($approvalUserIds);
            }
        }
        
        if ($needsUpdate) {
            echo "Processing Pengujian ID: {$pengujian->id}\n";
            echo "  - Reason: $reason\n";
            echo "  - Actual penguji: " . implode(', ', $pengujiIds) . "\n";
            
            // Force re-initialize
            $pengujian->initializeApprovalStatus();
            $pengujian->refresh();
            
            echo "  - ✓ Approval status re-initialized\n";
            echo "  - New data: " . json_encode($pengujian->persetujuan_penguji) . "\n\n";
            $fixed++;
        } else {
            $skipped++;
        }
    } else {
        $skipped++;
    }
}

echo "\n=========================================\n";
echo "Fix completed!\n";
echo "Fixed: $fixed records\n";
echo "Skipped: $skipped records (correct or no penguji)\n";
