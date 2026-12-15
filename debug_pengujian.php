<?php

/**
 * Script untuk debug pengujian record
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pengujian;

// Record yang berhasil
$id1 = '7d8aee49-18cf-4daf-ba42-de61646b649a';
// Record yang tidak muncul
$id2 = '5f009739-c5f4-48f9-bb72-79a5418357c6';

echo "=== DEBUG PENGUJIAN RECORDS ===\n\n";

foreach ([$id1, $id2] as $id) {
    echo "Checking ID: $id\n";
    echo str_repeat("-", 80) . "\n";
    
    $pengujian = Pengujian::find($id);
    
    if (!$pengujian) {
        echo "  ❌ Record not found!\n\n";
        continue;
    }
    
    echo "  Record found!\n";
    
    // Cek hasil uji
    echo "\n  📋 Hasil Pengujian:\n";
    echo "     - hasil_pra_uji: " . ($pengujian->hasil_pra_uji ?? 'NULL') . "\n";
    echo "     - hasil_uji_emisi: " . ($pengujian->hasil_uji_emisi ?? 'NULL') . "\n";
    echo "     - hasil_uji_pit_lift: " . ($pengujian->hasil_uji_pit_lift ?? 'NULL') . "\n";
    echo "     - hasil_uji_lampu: " . ($pengujian->hasil_uji_lampu ?? 'NULL') . "\n";
    echo "     - hasil_uji_rem: " . ($pengujian->hasil_uji_rem ?? 'NULL') . "\n";
    echo "     - hasil_uji_kuncup: " . ($pengujian->hasil_uji_kuncup ?? 'NULL') . "\n";
    echo "     - hasil_uji_speedo: " . ($pengujian->hasil_uji_speedo ?? 'NULL') . "\n";
    
    // Check if all tests completed
    $allTestsCompleted = !is_null($pengujian->hasil_pra_uji) &&
        !is_null($pengujian->hasil_uji_emisi) &&
        !is_null($pengujian->hasil_uji_pit_lift) &&
        !is_null($pengujian->hasil_uji_lampu) &&
        !is_null($pengujian->hasil_uji_rem) &&
        !is_null($pengujian->hasil_uji_kuncup) &&
        !is_null($pengujian->hasil_uji_speedo);
    
    echo "\n  ✅ All Tests Completed: " . ($allTestsCompleted ? 'YES' : 'NO') . "\n";
    
    // Cek PIC penguji
    echo "\n  👥 PIC Penguji:\n";
    echo "     - pic_pra_uji: " . ($pengujian->pic_pra_uji ?? 'NULL') . "\n";
    echo "     - pic_uji_emisi: " . ($pengujian->pic_uji_emisi ?? 'NULL') . "\n";
    echo "     - pic_uji_pit_lift: " . ($pengujian->pic_uji_pit_lift ?? 'NULL') . "\n";
    echo "     - pic_uji_lampu: " . ($pengujian->pic_uji_lampu ?? 'NULL') . "\n";
    echo "     - pic_uji_rem: " . ($pengujian->pic_uji_rem ?? 'NULL') . "\n";
    echo "     - pic_uji_kuncup: " . ($pengujian->pic_uji_kuncup ?? 'NULL') . "\n";
    echo "     - pic_uji_speedo: " . ($pengujian->pic_uji_speedo ?? 'NULL') . "\n";
    
    // Get distinct penguji
    $pengujiIds = $pengujian->distinct_penguji;
    echo "\n  📊 Distinct Penguji IDs: " . json_encode($pengujiIds) . "\n";
    echo "  📊 Count: " . count($pengujiIds) . "\n";
    
    // Cek persetujuan_penguji
    echo "\n  ✍️ Persetujuan Penguji:\n";
    if (empty($pengujian->persetujuan_penguji)) {
        echo "     ❌ EMPTY / NULL\n";
    } else {
        echo "     ✅ Data exists:\n";
        echo "     " . json_encode($pengujian->persetujuan_penguji, JSON_PRETTY_PRINT) . "\n";
    }
    
    // Determine if card should show
    $shouldShowCard = $allTestsCompleted && count($pengujiIds) > 0;
    echo "\n  🎯 Should Show Approval Card: " . ($shouldShowCard ? '✅ YES' : '❌ NO') . "\n";
    
    if (!$shouldShowCard) {
        echo "  ⚠️ Reason: ";
        if (!$allTestsCompleted) {
            echo "Not all tests completed\n";
        } elseif (count($pengujiIds) == 0) {
            echo "No penguji assigned\n";
        }
    }
    
    echo "\n" . str_repeat("=", 80) . "\n\n";
}
