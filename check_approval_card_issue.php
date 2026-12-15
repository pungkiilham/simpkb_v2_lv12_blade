<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pengujian;
use App\Models\User;
use Illuminate\Support\Facades\File;

$id = '5f009739-c5f4-48f9-bb72-79a5418357c6';

$output = [];
$output[] = "================================================================";
$output[] = "LAPORAN CEK APPROVAL CARD - TIDAK MUNCUL";
$output[] = "Record ID: $id";
$output[] = "Tanggal: " . date('Y-m-d H:i:s');
$output[] = "================================================================";
$output[] = "";

// ============== 1. CEK DATA PENGUJIAN ==============
$output[] = "1. CEK DATA PENGUJIAN";
$output[] = str_repeat("-", 60);

$pengujian = Pengujian::find($id);

if (!$pengujian) {
    $output[] = "❌ MASALAH KRITIS: Record tidak ditemukan di database!";
    $output[] = "   Solusi: Pastikan ID benar atau data belum terhapus";
    File::put('LAPORAN_APPROVAL_CARD_ERROR.txt', implode("\n", $output));
    echo "File laporan dibuat: LAPORAN_APPROVAL_CARD_ERROR.txt\n";
    exit;
}

$output[] = "✅ Record ditemukan";
$output[] = "";

// ============== 2. CEK PENGUJI ==============
$output[] = "2. CEK PENGUJI YANG DITUGASKAN";
$output[] = str_repeat("-", 60);

$output[] = "PIC per jenis uji:";
$output[] = "  - pic_pra_uji: " . ($pengujian->pic_pra_uji ?? 'NULL');
$output[] = "  - pic_uji_emisi: " . ($pengujian->pic_uji_emisi ?? 'NULL');
$output[] = "  - pic_uji_pit_lift: " . ($pengujian->pic_uji_pit_lift ?? 'NULL');
$output[] = "  - pic_uji_lampu: " . ($pengujian->pic_uji_lampu ?? 'NULL');
$output[] = "  - pic_uji_rem: " . ($pengujian->pic_uji_rem ?? 'NULL');
$output[] = "  - pic_uji_kuncup: " . ($pengujian->pic_uji_kuncup ?? 'NULL');
$output[] = "  - pic_uji_speedo: " . ($pengujian->pic_uji_speedo ?? 'NULL');
$output[] = "";

$pengujiIds = $pengujian->distinct_penguji;
$output[] = "Distinct Penguji IDs: " . json_encode($pengujiIds);
$output[] = "Jumlah: " . count($pengujiIds);

if (count($pengujiIds) == 0) {
    $output[] = "";
    $output[] = "❌ MASALAH: Tidak ada penguji yang ditugaskan!";
    $output[] = "   PENYEBAB: Semua pic_* bernilai NULL";
    $output[] = "   SOLUSI: Assign penguji ke setiap jenis pengujian";
    $output[] = "   DAMPAK: Card approval TIDAK AKAN MUNCUL karena kondisi";
    $output[] = "           @if(count(\$pengujiUsers) > 0) tidak terpenuhi";
    File::put('LAPORAN_APPROVAL_CARD_ERROR.txt', implode("\n", $output));
    echo "File laporan dibuat: LAPORAN_APPROVAL_CARD_ERROR.txt\n";
    exit;
}

$pengujiUsers = User::whereIn('id', $pengujiIds)->get();

$output[] = "";
$output[] = "Detail penguji:";
foreach ($pengujiUsers as $user) {
    $user->load('role');
    $output[] = "  ✅ User ID {$user->id}: {$user->name} - Role: " . ($user->role->name ?? 'N/A');
}

$output[] = "";
$output[] = "✅ KONDISI 1 OK: Ada " . count($pengujiUsers) . " penguji";
$output[] = "";

// ============== 3. CEK PERSETUJUAN_PENGUJI ==============
$output[] = "3. CEK DATA PERSETUJUAN_PENGUJI";
$output[] = str_repeat("-", 60);

if (empty($pengujian->persetujuan_penguji)) {
    $output[] = "⚠️  persetujuan_penguji KOSONG - perlu di-initialize";
    $pengujian->initializeApprovalStatus();
    $pengujian->refresh();
    $output[] = "✅ Berhasil di-initialize";
}

$output[] = "Data persetujuan_penguji:";
$output[] = json_encode($pengujian->persetujuan_penguji, JSON_PRETTY_PRINT);
$output[] = "";
$output[] = "✅ KONDISI 2 OK: persetujuan_penguji ada";
$output[] = "";

// ============== 4. CEK STATUS PENGUJIAN ==============
$output[] = "4. CEK STATUS HASIL PENGUJIAN";
$output[] = str_repeat("-", 60);

$allTestsCompleted = !is_null($pengujian->hasil_pra_uji) &&
    !is_null($pengujian->hasil_uji_emisi) &&
    !is_null($pengujian->hasil_uji_pit_lift) &&
    !is_null($pengujian->hasil_uji_lampu) &&
    !is_null($pengujian->hasil_uji_rem) &&
    !is_null($pengujian->hasil_uji_kuncup) &&
    !is_null($pengujian->hasil_uji_speedo);

$output[] = "Semua test selesai: " . ($allTestsCompleted ? '✅ YA' : '❌ TIDAK');
$output[] = "";
$output[] = "Detail per uji:";
$output[] = "  - hasil_pra_uji: " . (is_null($pengujian->hasil_pra_uji) ? '❌ NULL' : '✅ ' . $pengujian->hasil_pra_uji);
$output[] = "  - hasil_uji_emisi: " . (is_null($pengujian->hasil_uji_emisi) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_emisi);
$output[] = "  - hasil_uji_pit_lift: " . (is_null($pengujian->hasil_uji_pit_lift) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_pit_lift);
$output[] = "  - hasil_uji_lampu: " . (is_null($pengujian->hasil_uji_lampu) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_lampu);
$output[] = "  - hasil_uji_rem: " . (is_null($pengujian->hasil_uji_rem) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_rem);
$output[] = "  - hasil_uji_kuncup: " . (is_null($pengujian->hasil_uji_kuncup) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_kuncup);
$output[] = "  - hasil_uji_speedo: " . (is_null($pengujian->hasil_uji_speedo) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_speedo);
$output[] = "";

if ($allTestsCompleted) {
    $output[] = "✅ KONDISI 3 OK: Semua test selesai (button approve akan aktif)";
} else {
    $output[] = "⚠️  KONDISI 3: Test belum selesai (button approve tidak aktif, tapi card tetap muncul)";
}
$output[] = "";

// ============== 5. CEK FILE BLADE ==============
$output[] = "5. CEK FILE BLADE COMPONENT";
$output[] = str_repeat("-", 60);

$approvalCardsPath = resource_path('views/pages/jenisLayanan/pengujian/components/approval-cards.blade.php');
$rekapujiPath = resource_path('views/pages/jenisLayanan/pengujian/components/rekapuji.blade.php');
$pengujianPath = resource_path('views/pages/jenisLayanan/pengujian/pengujian.blade.php');

$output[] = "File approval-cards.blade.php: " . (File::exists($approvalCardsPath) ? '✅ Ada' : '❌ Tidak ada');
$output[] = "File rekapuji.blade.php: " . (File::exists($rekapujiPath) ? '✅ Ada' : '❌ Tidak ada');
$output[] = "File pengujian.blade.php: " . (File::exists($pengujianPath) ? '✅ Ada' : '❌ Tidak ada');
$output[] = "";

if (File::exists($approvalCardsPath)) {
    $approvalContent = File::get($approvalCardsPath);
    
    // Cek kondisi di file
    if (strpos($approvalContent, '@if(count($pengujiUsers) > 0)') !== false) {
        $output[] = "✅ Kondisi '@if(count(\$pengujiUsers) > 0)' ditemukan";
    } else {
        $output[] = "❌ MASALAH: Kondisi '@if(count(\$pengujiUsers) > 0)' TIDAK ditemukan!";
        $output[] = "   File mungkin corrupt atau belum di-update";
    }
    
    $output[] = "";
}

if (File::exists($rekapujiPath)) {
    $rekapujiContent = File::get($rekapujiPath);
    
    if (strpos($rekapujiContent, "approval-cards") !== false) {
        $output[] = "✅ Include approval-cards ditemukan di rekapuji.blade.php";
    } else {
        $output[] = "❌ MASALAH KRITIS: approval-cards TIDAK di-include di rekapuji.blade.php!";
    }
    $output[] = "";
}

if (File::exists($pengujianPath)) {
    $pengujianContent = File::get($pengujianPath);
    
    if (strpos($pengujianContent, "rekapuji") !== false) {
        $output[] = "✅ Include rekapuji ditemukan di pengujian.blade.php";
    } else {
        $output[] = "❌ MASALAH KRITIS: rekapuji TIDAK di-include di pengujian.blade.php!";
    }
    $output[] = "";
}

// ============== 6. CEK KONDISI BLADE DETAIL ==============
$output[] = "6. ANALISA KONDISI BLADE LENGKAP";
$output[] = str_repeat("-", 60);

if (File::exists($approvalCardsPath)) {
    $content = File::get($approvalCardsPath);
    
    // Cek baris awal file
    $lines = explode("\n", $content);
    $firstLines = array_slice($lines, 0, 35);
    
    $foundCondition = false;
    $lineNumber = 0;
    
    foreach ($firstLines as $i => $line) {
        if (strpos($line, '@if(count($pengujiUsers) > 0)') !== false) {
            $foundCondition = true;
            $lineNumber = $i + 1;
            break;
        }
    }
    
    if ($foundCondition) {
        $output[] = "✅ Kondisi utama ditemukan di baris $lineNumber";
        $output[] = "   Kondisi: @if(count(\$pengujiUsers) > 0)";
        $output[] = "   Nilai \$pengujiUsers: " . count($pengujiUsers);
        $output[] = "   Hasil evaluasi: " . (count($pengujiUsers) > 0 ? 'TRUE (card MUNCUL)' : 'FALSE (card TIDAK MUNCUL)');
    } else {
        $output[] = "❌ MASALAH: Kondisi tidak ditemukan di 35 baris pertama";
        $output[] = "   File mungkin tidak sesuai dengan expected structure";
    }
    
    $output[] = "";
}

// ============== KESIMPULAN ==============
$output[] = "";
$output[] = str_repeat("=", 60);
$output[] = "KESIMPULAN DAN DIAGNOSA";
$output[] = str_repeat("=", 60);
$output[] = "";

$hasIssue = false;
$issues = [];

if (count($pengujiUsers) == 0) {
    $hasIssue = true;
    $issues[] = "❌ KRITIS: Tidak ada penguji - card TIDAK AKAN MUNCUL";
}

if (!File::exists($approvalCardsPath)) {
    $hasIssue = true;
    $issues[] = "❌ KRITIS: File approval-cards.blade.php tidak ada";
}

if (!File::exists($rekapujiPath)) {
    $hasIssue = true;
    $issues[] = "❌ KRITIS: File rekapuji.blade.php tidak ada";
}

if ($hasIssue) {
    $output[] = "STATUS: ❌ ADA MASALAH DI DATA/FILE";
    $output[] = "";
    $output[] = "Masalah yang ditemukan:";
    foreach ($issues as $issue) {
        $output[] = $issue;
    }
} else {
    $output[] = "STATUS: ✅ SEMUA KONDISI TERPENUHI";
    $output[] = "";
    $output[] = "Data dan file sudah benar, card SEHARUSNYA MUNCUL!";
    $output[] = "";
    $output[] = "Jika card tetap tidak muncul, kemungkinan penyebab:";
    $output[] = "1. Cache browser - Hard refresh (Ctrl + Shift + R)";
    $output[] = "2. Cache view Laravel - Run: php artisan view:clear";
    $output[] = "3. Error JavaScript di browser - Cek Console (F12)";
    $output[] = "4. CSS hide element - Inspect element di browser";
    $output[] = "5. Variable tidak di-pass dari controller";
    $output[] = "";
    $output[] = "Cek controller PengujianController method edit():";
    $output[] = "Pastikan ada: compact('pengujian', 'kendaraan', 'is_editable',";
    $output[] = "              'is_enable_verification', 'ms_results',";
    $output[] = "              'pengujiUsers', 'allPengujiApproved')";
}

$output[] = "";
$output[] = str_repeat("=", 60);
$output[] = "END OF REPORT";
$output[] = str_repeat("=", 60);

// Simpan ke file
$filename = 'LAPORAN_APPROVAL_CARD_' . date('Ymd_His') . '.txt';
File::put($filename, implode("\n", $output));

echo "✅ File laporan berhasil dibuat: $filename\n\n";
echo "Ringkasan:\n";
echo "  - Record ID: $id\n";
echo "  - Jumlah penguji: " . count($pengujiUsers) . "\n";
echo "  - Test selesai: " . ($allTestsCompleted ? 'Ya' : 'Tidak') . "\n";
echo "  - Card seharusnya: " . ($hasIssue ? 'TIDAK MUNCUL (ada masalah)' : 'MUNCUL (semua OK)') . "\n";
echo "\nBaca file laporan untuk detail lengkap.\n";
