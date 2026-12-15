<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pengujian;

$id = '5f009739-c5f4-48f9-bb72-79a5418357c6';

echo "================================================================\n";
echo "FIX USER ID MISMATCH - APPROVAL PENGUJI\n";
echo "================================================================\n\n";

$pengujian = Pengujian::find($id);

if (!$pengujian) {
    echo "❌ Record tidak ditemukan!\n";
    exit;
}

echo "Record ID: $id\n\n";

// Cek distinct penguji
$pengujiIds = $pengujian->distinct_penguji;
echo "Penguji yang ditugaskan (dari pic_*):\n";
print_r($pengujiIds);
echo "\n";

// Cek persetujuan saat ini
echo "Data persetujuan_penguji SEBELUM fix:\n";
echo json_encode($pengujian->persetujuan_penguji, JSON_PRETTY_PRINT) . "\n\n";

// Ambil user_id dari persetujuan
$persetujuan = $pengujian->persetujuan_penguji;
if ($persetujuan && isset($persetujuan['penguji_1'])) {
    echo "User ID di persetujuan_penguji: " . $persetujuan['penguji_1']['user_id'] . "\n";
}
echo "\n";

echo "⚠️  MASALAH DITEMUKAN: User ID tidak cocok!\n";
echo "   Penguji ditugaskan: " . implode(', ', $pengujiIds) . "\n";
echo "   User di persetujuan: " . ($persetujuan['penguji_1']['user_id'] ?? 'N/A') . "\n\n";

// Force re-initialize dengan data yang benar
echo "🔧 Memaksa re-initialize dengan data penguji yang benar...\n\n";

// Hapus persetujuan lama
$pengujian->persetujuan_penguji = null;
$pengujian->save();

// Re-initialize
$pengujian->initializeApprovalStatus();
$pengujian->refresh();

echo "✅ Berhasil di-reinitialize!\n\n";

echo "Data persetujuan_penguji SETELAH fix:\n";
echo json_encode($pengujian->persetujuan_penguji, JSON_PRETTY_PRINT) . "\n\n";

// Verifikasi
$newPersetujuan = $pengujian->persetujuan_penguji;
$newUserId = $newPersetujuan['penguji_1']['user_id'] ?? null;

echo "================================================================\n";
echo "VERIFIKASI\n";
echo "================================================================\n";
echo "User ID sekarang: $newUserId\n";
echo "User ID yang seharusnya: " . $pengujiIds[0] . "\n";

if ($newUserId == $pengujiIds[0]) {
    echo "\n✅ SUKSES! User ID sekarang sudah COCOK!\n";
    echo "   Card approval seharusnya MUNCUL sekarang.\n";
} else {
    echo "\n❌ GAGAL! User ID masih tidak cocok!\n";
}

echo "\n================================================================\n";
echo "SELESAI\n";
echo "================================================================\n";
