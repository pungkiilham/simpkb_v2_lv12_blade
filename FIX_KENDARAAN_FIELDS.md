# Fix Field Tidak Tersimpan di Tambah Kendaraan

## Masalah
Field-field berikut tidak tersimpan saat tambah kendaraan baru di `/tambahkendaraan`:
1. ✅ Jenis Kendaraan (`vehicle_type_id`)
2. ✅ Sub Jenis Kendaraan (`vehicle_sub_id`)
3. ✅ Merek/DataBrand (`vehicle_brand_id`)
4. ✅ Tipe/DataVarianType (`vehicle_varian_type_id`)
5. ✅ Varian Data (`vehicle_varian_id`)
6. ✅ Keterangan Asal Kendaraan (`area_id`)
7. ✅ Kelas Jalan (`kelasjalan_id`)
8. ✅ Jenis Bahan Bakar (`fuel_id`)

## Penyebab
Field-field foreign key baru **TIDAK DISIMPAN** di method `KendaraanController@store()` meskipun kolom sudah ada di database.

## Solusi Yang Dilakukan

### 1. ✅ Update Migration
File: `database/migrations/2026_01_04_011340_add_foreign_keys_to_kendaraans_table_v2.php`
- Menambahkan kolom `vehicle_varian_id` yang missing
- Update foreign key constraint untuk `vehicle_varian_id`
- Update method `down()` untuk drop kolom dengan benar

### 2. ✅ Update Controller Store
File: `app/Http/Controllers/KendaraanController.php`
Menambahkan field foreign key baru di `store()` method:
```php
// Foreign keys baru
'kelasjalan_id' => $request->kelasjalan_id ?? null,
'fuel_id' => $request->fuel_id ?? null,
'vehicle_brand_id' => $request->vehicle_brand_id ?? null,
'vehicle_type_id' => $request->vehicle_type_id ?? null,
'vehicle_varian_type_id' => $request->vehicle_varian_type_id ?? null,
'vehicle_varian_id' => $request->vehicle_varian_id ?? null,
'vehicle_sub_id' => $request->vehicle_sub_id ?? null,
'user_id' => $request->user_id ?? null,
'area_id' => $request->area_id ?? null,
```

### 3. ✅ Verifikasi Database
Semua kolom sudah ada di database:
```
✓ ADA - kelasjalan_id
✓ ADA - fuel_id
✓ ADA - vehicle_brand_id
✓ ADA - vehicle_type_id
✓ ADA - vehicle_varian_type_id
✓ ADA - vehicle_varian_id
✓ ADA - vehicle_sub_id
✓ ADA - user_id
✓ ADA - area_id
```

### 4. ✅ Update Sudah Aman
Method `update()` sudah include semua field foreign key dengan benar.

## Testing

### Manual Test
1. Buka: http://localhost:8000/tambahkendaraan
2. Isi form dengan data lengkap termasuk:
   - Pilih Jenis Kendaraan
   - Pilih Sub Jenis Kendaraan
   - Pilih Merek (Brand)
   - Pilih Tipe (Varian Type)
   - Pilih Varian Data
   - Pilih Kelas Jalan
   - Pilih Jenis Bahan Bakar
   - Isi Keterangan Asal Kendaraan
3. Klik Simpan
4. Cek database apakah field tersebut tersimpan

### Verifikasi Database
```sql
SELECT 
    nomor_uji,
    vehicle_brand_id,
    vehicle_type_id,
    vehicle_varian_type_id,
    vehicle_varian_id,
    vehicle_sub_id,
    kelasjalan_id,
    fuel_id
FROM kendaraans 
ORDER BY created_at DESC 
LIMIT 1;
```

## Catatan Penting
- ✅ Migration sudah berjalan, kolom sudah ada di database
- ✅ Controller store() sudah di-update
- ✅ Controller update() sudah OK dari awal
- ✅ Validation rules sudah include semua field
- ⚠️ Pastikan form HTML mengirim field dengan name yang benar:
  - `vehicle_brand_id`
  - `vehicle_type_id`
  - `vehicle_varian_type_id`
  - `vehicle_varian_id`
  - `vehicle_sub_id`
  - `kelasjalan_id`
  - `fuel_id`
  - `area_id`

## Next Steps
Jika masih belum tersimpan, cek:
1. ✅ Form view di `resources/views/kendaraan/create.blade.php`
2. ✅ Pastikan JavaScript untuk populate dropdown berfungsi
3. ✅ Inspect Network tab saat submit form
4. ✅ Cek `$request->all()` di controller untuk debug

---
*Updated: 2026-01-08*
