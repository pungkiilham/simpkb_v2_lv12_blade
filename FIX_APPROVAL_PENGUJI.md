# Fix Approval Penguji - Documentation

## Masalah
Pada halaman pengujian (contoh: `/pengujian/86555ce0-d5ba-4ed5-ab1f-88d7bb159382/edit`), meskipun ada 2 penguji yang mengerjakan pengujian, hanya muncul 1 card persetujuan penguji.

## Penyebab
1. Sistem approval hanya diinisialisasi sekali ketika pertama kali ada penguji
2. Jika penguji kedua ditambahkan kemudian (mengisi jenis uji yang berbeda), approval status tidak di-update untuk menambahkan penguji baru
3. Hal ini menyebabkan jumlah approval cards tidak sesuai dengan jumlah penguji aktual

## Solusi

### 1. Tambah Method `syncApprovalStatus()` di Model Pengujian
File: `app/Models/Pengujian.php`

Method baru ini akan:
- Memeriksa penguji yang sudah ada di sistem approval
- Mendeteksi penguji baru yang belum ada di approval status
- Menambahkan penguji baru ke approval status dengan status "pending"

```php
public function syncApprovalStatus()
{
    $currentPengujiIds = $this->distinct_penguji;
    $approvalStatus = $this->persetujuan_penguji ?? [];
    
    // Get user IDs already in approval system
    $existingUserIds = [];
    foreach ($approvalStatus as $data) {
        if (isset($data['user_id'])) {
            $existingUserIds[] = $data['user_id'];
        }
    }
    
    // Find new penguji that need to be added
    $newPengujiIds = array_diff($currentPengujiIds, $existingUserIds);
    
    if (empty($newPengujiIds)) {
        return false; // No changes needed
    }
    
    // Add new penguji to approval status
    $maxIndex = count($approvalStatus);
    foreach ($newPengujiIds as $userId) {
        $maxIndex++;
        $key = 'penguji_' . $maxIndex;
        $approvalStatus[$key] = [
            'user_id' => $userId,
            'status' => 'pending'
        ];
    }
    
    $this->persetujuan_penguji = $approvalStatus;
    return $this->save();
}
```

### 2. Update Controller untuk Memanggil Sync
File: `app/Http/Controllers/PengujianController.php`

Di method `edit()` dan `show()`, tambahkan logic untuk sync approval status:

```php
if (count($pengujiIds) > 0) {
    $pengujiUsers = User::whereIn('id', $pengujiIds)->get();

    // Initialize approval if not yet initialized
    if (empty($pengujian->persetujuan_penguji)) {
        $pengujian->initializeApprovalStatus();
        $pengujian->refresh();
    } else {
        // Sync approval status to add any new penguji
        $changed = $pengujian->syncApprovalStatus();
        if ($changed) {
            $pengujian->refresh();
        }
    }
}
```

### 3. Fix Data yang Sudah Ada
Script: `fix_approval_sync.php`

Script ini dijalankan untuk memperbaiki data pengujian yang sudah ada:
- Total pengujian diperiksa: **6,873**
- Total pengujian diperbaiki: **6,709**

## Testing

### Before Fix
```
Pengujian ID: 86555ce0-d5ba-4ed5-ab1f-88d7bb159382
Jumlah Penguji: 2 (User ID: 11, 10)
Jumlah Approval Cards: 1 ❌
```

### After Fix
```
Pengujian ID: 86555ce0-d5ba-4ed5-ab1f-88d7bb159382
Jumlah Penguji: 2 (User ID: 11, 10)
Jumlah Approval Cards: 2 ✅
  - penguji_1: User ID 11 - Status: pending
  - penguji_2: User ID 10 - Status: pending
```

## Cara Kerja

1. **Saat halaman edit/show dibuka:**
   - Sistem mengambil daftar penguji dari field `pic_*` (pic_pra_uji, pic_uji_emisi, dll)
   - Membuat array unique dari semua pic yang tidak null
   - Memeriksa apakah approval status sudah ada

2. **Jika approval status kosong:**
   - Panggil `initializeApprovalStatus()` untuk membuat approval baru

3. **Jika approval status sudah ada:**
   - Panggil `syncApprovalStatus()` untuk menambahkan penguji baru (jika ada)
   - Method ini membandingkan penguji aktual dengan yang ada di approval
   - Menambahkan penguji yang belum ada ke approval status

4. **Auto-sync kedepannya:**
   - Setiap kali halaman dibuka, sistem akan otomatis sync
   - Jika ada penguji baru ditambahkan, approval card akan otomatis muncul

## Files Modified

1. `app/Models/Pengujian.php` - Tambah method `syncApprovalStatus()`
2. `app/Http/Controllers/PengujianController.php` - Update method `edit()` dan `show()`
3. `fix_approval_sync.php` - Script untuk fix data existing (one-time run)
4. `check_specific_pengujian.php` - Script helper untuk debug

## Tanggal Perbaikan
11 Januari 2026
