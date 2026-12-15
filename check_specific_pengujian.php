<?php

/**
 * Script untuk cek specific pengujian
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pengujian;

$pengujianId = '86555ce0-d5ba-4ed5-ab1f-88d7bb159382';

echo "=== Cek Pengujian ID: {$pengujianId} ===\n\n";

$pengujian = Pengujian::find($pengujianId);

if (!$pengujian) {
    echo "Pengujian tidak ditemukan!\n";
    exit;
}

echo "Informasi Pengujian:\n";
echo "-------------------\n";

// Get distinct penguji
$pengujiIds = $pengujian->distinct_penguji;
echo "Penguji IDs: " . implode(', ', $pengujiIds) . "\n";
echo "Jumlah Penguji: " . count($pengujiIds) . "\n\n";

// Get approval status
$approvalStatus = $pengujian->persetujuan_penguji ?? [];
echo "Approval Status:\n";
echo "Jumlah Approval Cards: " . count($approvalStatus) . "\n";

if (!empty($approvalStatus)) {
    foreach ($approvalStatus as $key => $data) {
        echo "  - {$key}: User ID {$data['user_id']} - Status: {$data['status']}\n";
    }
} else {
    echo "  (kosong)\n";
}

echo "\nDetail PIC per jenis uji:\n";
echo "  - Pra Uji: " . ($pengujian->pic_pra_uji ?? 'null') . "\n";
echo "  - Uji Emisi: " . ($pengujian->pic_uji_emisi ?? 'null') . "\n";
echo "  - Uji Pit/Lift: " . ($pengujian->pic_uji_pit_lift ?? 'null') . "\n";
echo "  - Uji Lampu: " . ($pengujian->pic_uji_lampu ?? 'null') . "\n";
echo "  - Uji Rem: " . ($pengujian->pic_uji_rem ?? 'null') . "\n";
echo "  - Uji Kuncup: " . ($pengujian->pic_uji_kuncup ?? 'null') . "\n";
echo "  - Uji Speedo: " . ($pengujian->pic_uji_speedo ?? 'null') . "\n";

echo "\n✓ Selesai!\n";
