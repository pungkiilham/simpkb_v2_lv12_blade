# Update: Auto-Fill Field Tipe dan Varian Kendaraan

## Perubahan
Field `tipe` dan `varian_kendaraan` di tabel `kendaraans` sekarang **otomatis diisi** dari `DataVarianType.vehicle_varian_type_name` saat menambah atau mengedit kendaraan.

## Detail Implementasi

### 1. Migration Baru
**File:** `database/migrations/2026_01_08_060744_add_varian_kendaraan_to_kendaraans_table.php`

Menambahkan kolom `varian_kendaraan` di tabel `kendaraans`:
```php
$table->string('varian_kendaraan', 100)
    ->nullable()
    ->after('tipe')
    ->comment('Diisi dari DataVarianType.vehicle_varian_type_name');
```

Status: ✅ **Migration sudah dijalankan**

### 2. Controller Update

**File:** `app/Http/Controllers/KendaraanController.php`

#### Method `store()` - Tambah Kendaraan
```php
// Query vehicle_varian_type_name dari DataVarianType
$varianTypeName = null;
if ($request->input('vehicle_varian_type_id')) {
    $varianType = DB::table('DataVarianType')
        ->where('vehicle_varian_type_id', $request->input('vehicle_varian_type_id'))
        ->first();
    $varianTypeName = $varianType ? $varianType->vehicle_varian_type_name : null;
}

// Insert ke database
'tipe' => $varianTypeName ?? ($request->tipe ?? ''),
'varian_kendaraan' => $varianTypeName ?? null,
```

#### Method `update()` - Edit Kendaraan
```php
// Query vehicle_varian_type_name dari DataVarianType
$varianTypeName = null;
if ($request->input('vehicle_varian_type_id')) {
    $varianType = DB::table('DataVarianType')
        ->where('vehicle_varian_type_id', $request->input('vehicle_varian_type_id'))
        ->first();
    $varianTypeName = $varianType ? $varianType->vehicle_varian_type_name : null;
}

// Update ke database
'tipe' => $varianTypeName ?? $request->input('tipe'),
'varian_kendaraan' => $varianTypeName,
```

### 3. Model Update

**File:** `app/Models/Kendaraan.php`

Menambahkan `varian_kendaraan` ke `$fillable`:
```php
protected $fillable = [
    // ... fields lainnya
    'tipe', 'varian_kendaraan', 'nama_importir',
    // ...
];
```

## Logic Flow

### Saat Tambah Kendaraan:
1. User memilih **DataVarianType** dari dropdown (misal: "Colt Fe")
2. Backend mengambil `vehicle_varian_type_id` dari form
3. Query ke `DataVarianType` untuk mendapatkan `vehicle_varian_type_name`
4. Field `tipe` dan `varian_kendaraan` **otomatis diisi** dengan "Colt Fe"
5. Data tersimpan ke database

### Saat Edit Kendaraan:
1. User bisa mengubah **DataVarianType**
2. Jika `vehicle_varian_type_id` berubah:
   - Query ulang ke `DataVarianType`
   - Update `tipe` dan `varian_kendaraan` dengan nilai baru
3. Jika `vehicle_varian_type_id` kosong:
   - `tipe` tetap menggunakan nilai dari form (manual input)
   - `varian_kendaraan` menjadi NULL

## Contoh Data

Jika user memilih:
- **Brand:** Mitsubishi (ID: 38)
- **Varian Type:** Colt Fe (ID: 24)

Maka otomatis tersimpan:
```
merk: "Mitsubishi"  (dari DataBrand.vehicle_brand_name)
tipe: "Colt Fe"     (dari DataVarianType.vehicle_varian_type_name)
varian_kendaraan: "Colt Fe"  (dari DataVarianType.vehicle_varian_type_name)
vehicle_brand_id: 38
vehicle_varian_type_id: 24
```

## Catatan Penting

1. ✅ **Backward Compatible:** 
   - Jika `vehicle_varian_type_id` tidak dipilih, field `tipe` masih bisa diisi manual
   - Field `varian_kendaraan` nullable, tidak akan error jika kosong

2. ✅ **Konsistensi Data:**
   - Field `merk`, `tipe`, dan `varian_kendaraan` sekarang **otomatis sinkron** dengan master data
   - Mengurangi human error saat input manual

3. ⚠️ **Form Requirement:**
   - Pastikan form tambah/edit kendaraan sudah ada dropdown untuk `vehicle_varian_type_id`
   - Field `tipe` di form bisa dijadikan readonly atau dihapus (karena auto-fill)

## Testing

Test otomatis sudah dilakukan:
```
✓ Field 'varian_kendaraan' berhasil ditambahkan (varchar 100)
✓ Query DataVarianType berfungsi dengan baik
✓ Logic auto-fill sudah diimplementasikan di controller
✓ Model Kendaraan sudah include fillable
```

Manual testing diperlukan:
1. Tambah kendaraan baru dengan memilih DataVarianType
2. Cek database apakah `tipe` dan `varian_kendaraan` terisi otomatis
3. Edit kendaraan dan ubah DataVarianType
4. Verifikasi field ikut ter-update

---
**Updated:** 2026-01-08  
**Migration:** `2026_01_08_060744_add_varian_kendaraan_to_kendaraans_table`
