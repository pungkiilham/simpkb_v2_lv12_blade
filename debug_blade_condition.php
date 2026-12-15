<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pengujian;
use App\Models\User;

$id = '5f009739-c5f4-48f9-bb72-79a5418357c6';

echo "\n";
echo "================================================================\n";
echo "DEBUG BLADE CONDITION - APPROVAL CARD\n";
echo "================================================================\n";
echo "URL: http://localhost:8000/pengujian/$id/edit\n";
echo "================================================================\n\n";

// Load pengujian
$pengujian = Pengujian::find($id);

if (!$pengujian) {
    echo "❌ Record tidak ditemukan!\n";
    exit;
}

echo "✅ Record ditemukan: $id\n\n";

// ============== SIMULASI CONTROLLER LOGIC ==============
echo "================================================================\n";
echo "1. SIMULASI CONTROLLER LOGIC (PengujianController::edit)\n";
echo "================================================================\n\n";

// Ambil distinct penguji (dari pic_*)
$pengujiIds = $pengujian->distinct_penguji;
echo "Step 1: \$pengujiIds = \$pengujian->distinct_penguji\n";
echo "Result: " . json_encode($pengujiIds) . "\n";
echo "Count : " . count($pengujiIds) . "\n\n";

// Load penguji users
$pengujiUsers = User::whereIn('id', $pengujiIds)->get();
echo "Step 2: \$pengujiUsers = User::whereIn('id', \$pengujiIds)->get()\n";
echo "Result: " . $pengujiUsers->count() . " users loaded\n";

if ($pengujiUsers->count() > 0) {
    echo "Users:\n";
    foreach ($pengujiUsers as $user) {
        echo "  - ID: {$user->id}, Nama: {$user->nama_lengkap}\n";
    }
} else {
    echo "  ⚠️  TIDAK ADA USER!\n";
}
echo "\n";

// Cek persetujuan_penguji
echo "Step 3: Cek \$pengujian->persetujuan_penguji\n";
$persetujuan = $pengujian->persetujuan_penguji;
echo "Result: " . json_encode($persetujuan, JSON_PRETTY_PRINT) . "\n\n";

// ============== SIMULASI BLADE CONDITION ==============
echo "================================================================\n";
echo "2. SIMULASI BLADE CONDITION\n";
echo "================================================================\n\n";

echo "File: approval-cards.blade.php\n";
echo "Baris 32: @if(count(\$pengujiUsers) > 0)\n\n";

echo "Evaluasi kondisi:\n";
echo "  count(\$pengujiUsers) = " . count($pengujiUsers) . "\n";
echo "  count(\$pengujiUsers) > 0 = " . (count($pengujiUsers) > 0 ? 'TRUE ✅' : 'FALSE ❌') . "\n\n";

if (count($pengujiUsers) > 0) {
    echo "✅ KONDISI TERPENUHI - Card SEHARUSNYA MUNCUL!\n\n";
    
    // Cek detail loop
    echo "================================================================\n";
    echo "3. SIMULASI LOOP BLADE\n";
    echo "================================================================\n\n";
    
    $sortedPengujiUsers = $pengujiUsers->sortBy(function ($user) use ($pengujiIds) {
        return array_search($user->id, $pengujiIds);
    })->values();
    
    echo "@foreach(\$pengujiUsers->sortBy(...)->values() as \$index => \$user)\n\n";
    
    foreach ($sortedPengujiUsers as $index => $user) {
        echo "Loop ke-" . ($index + 1) . ":\n";
        echo "  \$user->id = {$user->id}\n";
        echo "  \$user->name = {$user->name}\n";
        
        $pengujiKey = 'penguji_' . ($index + 1);
        echo "  \$pengujiKey = '$pengujiKey'\n";
        
        // Cek persetujuan
        $status = 'pending';
        if ($persetujuan && isset($persetujuan[$pengujiKey])) {
            $status = $persetujuan[$pengujiKey]['status'] ?? 'pending';
            $storedUserId = $persetujuan[$pengujiKey]['user_id'] ?? null;
            
            echo "  \$persetujuan['$pengujiKey']['user_id'] = $storedUserId\n";
            echo "  \$persetujuan['$pengujiKey']['status'] = $status\n";
            
            // CEK MISMATCH!
            if ($storedUserId != $user->id) {
                echo "\n  ⚠️⚠️⚠️  MISMATCH DETECTED! ⚠️⚠️⚠️\n";
                echo "  User ID di loop: {$user->id}\n";
                echo "  User ID di persetujuan: $storedUserId\n";
                echo "  DAMPAK: Card untuk user ini TIDAK AKAN RENDER dengan benar!\n\n";
            } else {
                echo "  ✅ User ID MATCH!\n\n";
            }
        } else {
            echo "  ❌ persetujuan['$pengujiKey'] TIDAK ADA!\n";
            echo "  DAMPAK: Status default = 'pending'\n\n";
        }
    }
    
} else {
    echo "❌ KONDISI TIDAK TERPENUHI - Card TIDAK MUNCUL!\n";
    echo "\nPenyebab:\n";
    if (count($pengujiIds) == 0) {
        echo "  - Tidak ada penguji ditugaskan (semua pic_* NULL)\n";
    }
    if ($pengujiUsers->count() == 0) {
        echo "  - User dengan ID " . json_encode($pengujiIds) . " tidak ditemukan di database\n";
    }
}

echo "\n";
echo "================================================================\n";
echo "4. CEK DATA PERSETUJUAN VS PENGUJI\n";
echo "================================================================\n\n";

echo "Penguji yang ditugaskan:\n";
foreach ($pengujiIds as $idx => $id) {
    $key = 'penguji_' . ($idx + 1);
    $user = $pengujiUsers->firstWhere('id', $id);
    $userName = $user ? $user->nama_lengkap : 'USER NOT FOUND';
    
    echo "  $key: User ID $id ($userName)\n";
    
    // Cek di persetujuan
    if ($persetujuan && isset($persetujuan[$key])) {
        $storedId = $persetujuan[$key]['user_id'];
        $status = $persetujuan[$key]['status'];
        
        if ($storedId == $id) {
            echo "    ✅ persetujuan OK: user_id=$storedId, status=$status\n";
        } else {
            echo "    ❌ MISMATCH! persetujuan punya user_id=$storedId (bukan $id)\n";
        }
    } else {
        echo "    ❌ persetujuan untuk '$key' TIDAK ADA!\n";
    }
}

echo "\n";
echo "================================================================\n";
echo "KESIMPULAN\n";
echo "================================================================\n\n";

$hasIssue = false;
$issues = [];

if (count($pengujiUsers) == 0) {
    $hasIssue = true;
    $issues[] = "❌ KRITIS: count(\$pengujiUsers) = 0, card TIDAK MUNCUL!";
}

// Cek mismatch
foreach ($pengujiIds as $idx => $id) {
    $key = 'penguji_' . ($idx + 1);
    if ($persetujuan && isset($persetujuan[$key])) {
        $storedId = $persetujuan[$key]['user_id'];
        if ($storedId != $id) {
            $hasIssue = true;
            $issues[] = "❌ MISMATCH: $key seharusnya user_id=$id tapi database=$storedId";
        }
    } else {
        $hasIssue = true;
        $issues[] = "⚠️  WARNING: persetujuan['$key'] tidak ada (perlu initialize)";
    }
}

if ($hasIssue) {
    echo "STATUS: ❌ ADA MASALAH!\n\n";
    echo "Masalah yang ditemukan:\n";
    foreach ($issues as $issue) {
        echo "  $issue\n";
    }
    echo "\n";
    echo "SOLUSI:\n";
    echo "  Jalankan: php fix_user_id_mismatch.php\n";
    echo "  untuk re-initialize persetujuan_penguji dengan data yang benar.\n";
} else {
    echo "STATUS: ✅ SEMUA OK!\n\n";
    echo "Kondisi blade terpenuhi:\n";
    echo "  ✅ count(\$pengujiUsers) > 0\n";
    echo "  ✅ Data persetujuan_penguji match dengan penguji\n";
    echo "\n";
    echo "Card SEHARUSNYA MUNCUL!\n";
    echo "Jika tetap tidak muncul, coba:\n";
    echo "  1. Hard refresh browser (Ctrl + Shift + R)\n";
    echo "  2. php artisan view:clear\n";
    echo "  3. Cek console browser (F12) untuk error JS\n";
}

echo "\n================================================================\n";
echo "SELESAI\n";
echo "================================================================\n\n";
