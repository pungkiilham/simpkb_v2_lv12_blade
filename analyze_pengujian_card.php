<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pengujian;
use App\Models\User;

$id = '5f009739-c5f4-48f9-bb72-79a5418357c6';

echo "================================================================\n";
echo "ANALISA CARD PERSETUJUAN PENGUJI - RECORD: $id\n";
echo "================================================================\n\n";

$pengujian = Pengujian::find($id);

if (!$pengujian) {
    echo "❌ ERROR: Record tidak ditemukan!\n";
    exit;
}

echo "✅ Record ditemukan\n\n";

// ============== KONDISI 1: Cek Penguji Users ==============
echo "1️⃣  CEK PENGUJI USERS (count(\$pengujiUsers) > 0)\n";
echo str_repeat("-", 60) . "\n";

$pengujiIds = $pengujian->distinct_penguji;
echo "Distinct Penguji IDs: " . json_encode($pengujiIds) . "\n";
echo "Count: " . count($pengujiIds) . "\n";

$pengujiUsers = collect();
if (count($pengujiIds) > 0) {
    $pengujiUsers = User::whereIn('id', $pengujiIds)->get();
    echo "Penguji Users Count: " . $pengujiUsers->count() . "\n\n";
    
    foreach ($pengujiUsers as $user) {
        $roleName = ($user->role ? $user->role->name : 'No Role');
        echo "  - User ID {$user->id}: {$user->name} ({$roleName})\n";
    }
    
    echo "\n✅ KONDISI 1 TERPENUHI: Ada " . $pengujiUsers->count() . " penguji\n";
} else {
    echo "\n❌ KONDISI 1 TIDAK TERPENUHI: Tidak ada penguji\n";
    echo "   CARD TIDAK AKAN MUNCUL!\n";
    exit;
}

// ============== KONDISI 2: Cek Controller Variable ==============
echo "\n2️⃣  CEK VARIABLE DARI CONTROLLER\n";
echo str_repeat("-", 60) . "\n";

// Cek apakah persetujuan_penguji sudah di-initialize
if (empty($pengujian->persetujuan_penguji)) {
    echo "⚠️  persetujuan_penguji KOSONG - akan di-initialize\n";
    $pengujian->initializeApprovalStatus();
    $pengujian->refresh();
    echo "✅ persetujuan_penguji di-initialize: " . json_encode($pengujian->persetujuan_penguji) . "\n";
}

echo "persetujuan_penguji: " . json_encode($pengujian->persetujuan_penguji, JSON_PRETTY_PRINT) . "\n";
echo "\n✅ KONDISI 2 TERPENUHI: Variable tersedia\n";

// ============== KONDISI 3: Cek Blade Condition ==============
echo "\n3️⃣  CEK KONDISI BLADE (@if(count(\$pengujiUsers) > 0))\n";
echo str_repeat("-", 60) . "\n";

if (count($pengujiUsers) > 0) {
    echo "✅ KONDISI BLADE TERPENUHI: count(\$pengujiUsers) = " . count($pengujiUsers) . " > 0\n";
    echo "   CARD SEHARUSNYA MUNCUL!\n";
} else {
    echo "❌ KONDISI BLADE TIDAK TERPENUHI\n";
    echo "   CARD TIDAK AKAN MUNCUL!\n";
}

// ============== INFO TAMBAHAN ==============
echo "\n4️⃣  INFO TAMBAHAN - STATUS PENGUJIAN\n";
echo str_repeat("-", 60) . "\n";

$allTestsCompleted = !is_null($pengujian->hasil_pra_uji) &&
    !is_null($pengujian->hasil_uji_emisi) &&
    !is_null($pengujian->hasil_uji_pit_lift) &&
    !is_null($pengujian->hasil_uji_lampu) &&
    !is_null($pengujian->hasil_uji_rem) &&
    !is_null($pengujian->hasil_uji_kuncup) &&
    !is_null($pengujian->hasil_uji_speedo);

echo "Semua Test Completed: " . ($allTestsCompleted ? '✅ YA' : '❌ TIDAK') . "\n";

if (!$allTestsCompleted) {
    echo "\nStatus per jenis uji:\n";
    echo "  - hasil_pra_uji: " . (is_null($pengujian->hasil_pra_uji) ? '❌ NULL' : '✅ ' . $pengujian->hasil_pra_uji) . "\n";
    echo "  - hasil_uji_emisi: " . (is_null($pengujian->hasil_uji_emisi) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_emisi) . "\n";
    echo "  - hasil_uji_pit_lift: " . (is_null($pengujian->hasil_uji_pit_lift) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_pit_lift) . "\n";
    echo "  - hasil_uji_lampu: " . (is_null($pengujian->hasil_uji_lampu) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_lampu) . "\n";
    echo "  - hasil_uji_rem: " . (is_null($pengujian->hasil_uji_rem) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_rem) . "\n";
    echo "  - hasil_uji_kuncup: " . (is_null($pengujian->hasil_uji_kuncup) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_kuncup) . "\n";
    echo "  - hasil_uji_speedo: " . (is_null($pengujian->hasil_uji_speedo) ? '❌ NULL' : '✅ ' . $pengujian->hasil_uji_speedo) . "\n";
    
    echo "\n⚠️  CATATAN: Card akan muncul tapi button approve/reject tidak akan aktif\n";
}

// ============== CEK SORTED PENGUJI ==============
echo "\n5️⃣  CEK SORTED PENGUJI USERS\n";
echo str_repeat("-", 60) . "\n";

$sortedPengujiUsers = collect();
if (is_array($pengujian->persetujuan_penguji) && count($pengujian->persetujuan_penguji) > 0) {
    $sortedApprovals = $pengujian->persetujuan_penguji;
    ksort($sortedApprovals);

    foreach ($sortedApprovals as $key => $data) {
        $user = $pengujiUsers->firstWhere('id', $data['user_id']);
        if ($user) {
            $sortedPengujiUsers->push($user);
            echo "  ✅ $key: User {$user->id} ({$user->name}) - status: {$data['status']}\n";
        } else {
            echo "  ❌ $key: User ID {$data['user_id']} TIDAK DITEMUKAN!\n";
        }
    }
} else {
    $sortedPengujiUsers = $pengujiUsers;
    echo "  Menggunakan \$pengujiUsers langsung (persetujuan_penguji kosong)\n";
}

echo "\nSorted Penguji Users Count: " . $sortedPengujiUsers->count() . "\n";

if (count($sortedPengujiUsers) > 0) {
    echo "✅ KONDISI LOOP TERPENUHI: Card penguji akan di-render\n";
} else {
    echo "❌ KONDISI LOOP TIDAK TERPENUHI: Tidak ada penguji untuk di-render\n";
}

// ============== KESIMPULAN ==============
echo "\n" . str_repeat("=", 60) . "\n";
echo "KESIMPULAN ANALISA\n";
echo str_repeat("=", 60) . "\n";

$shouldShow = count($pengujiUsers) > 0;

if ($shouldShow) {
    echo "✅ CARD SEHARUSNYA MUNCUL!\n\n";
    echo "Alasan:\n";
    echo "  1. Ada penguji yang ditugaskan: " . count($pengujiUsers) . " orang\n";
    echo "  2. Variable controller tersedia\n";
    echo "  3. Kondisi blade terpenuhi: count(\$pengujiUsers) > 0\n";
    
    if (!$allTestsCompleted) {
        echo "\n⚠️  CATATAN:\n";
        echo "  - Card AKAN MUNCUL\n";
        echo "  - Button approve/reject TIDAK AKTIF (test belum selesai)\n";
        echo "  - Badge akan menunjukkan: '⏳ Menunggu Pengujian Selesai'\n";
    } else {
        echo "\n✅ Semua test selesai, button approve/reject AKTIF\n";
    }
    
    echo "\n🔍 JIKA CARD TETAP TIDAK MUNCUL, CEK:\n";
    echo "  1. Apakah file approval-cards.blade.php ter-load?\n";
    echo "  2. Apakah ada error di console browser?\n";
    echo "  3. Apakah cache Laravel sudah di-clear?\n";
    echo "     Run: php artisan view:clear\n";
    echo "  4. Apakah \$pengujiUsers di-pass dari controller ke view?\n";
    
} else {
    echo "❌ CARD TIDAK AKAN MUNCUL\n\n";
    echo "Alasan: Tidak ada penguji yang ditugaskan\n";
    echo "Solusi: Assign penguji ke pic_* columns\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
