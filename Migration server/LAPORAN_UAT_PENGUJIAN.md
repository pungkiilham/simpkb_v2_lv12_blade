# UAT REPORT v2 — SIM PKB: Alur Lengkap s.d. Selesai, 10 Jenis Pendaftaran
**Tanggal:** 15 Desember 2026, 17:00–17:35 WIB (addendum foto: 17:35–17:50 WIB; addendum E2E-browser & rekom: 17:50–18:10 WIB)
**Lingkungan:** VPS Jagoan `103.157.96.199` (Ubuntu 26.04, nginx, PHP 8.5-FPM, MySQL 8.4.13, Laravel 12.14.1)
**Metode:** HTTP-level nyata (curl + session + CSRF) sebagai user `uat_test` (role superadmin, penguji_id=1219). Verifikasi DB langsung setiap langkah. **WA tidak tersentuh sama sekali** (worker di-hold). Semua data test dihapus setelah UAT — DB kembali ke kondisi pre-UAT (terverifikasi).

## 🔬 ADDENDUM: Investigasi "Foto Pengujian Kadang Tidak Terupload" (17:35–17:50 WIB)

**Tiga akar masalah ditemukan, semuanya diperbaiki dan dibuktikan via browser nyata (Playwright/Chromium):**

1. **Symlink `public/storage` tidak pernah dibuat saat deploy** ← penyebab utama keluhan user.
   Upload sukses di server, tapi semua URL foto (`/storage/pengujian_photos/...`) **mengembalikan 404** → preview gagal → UI menampilkan "Foto tidak tersedia, silahkan upload ulang" → user mengira upload gagal dan mengulang. Fix: `php artisan storage:link` (script `fix_storage_link.sh`). Setelah fix: HTTP 200 + `image/jpeg`.
2. **Limit PHP default VPS: `upload_max_filesize=2M`, `post_max_size=8M`.**
   Foto >2MB dibuang diam-diam oleh PHP *sebelum* Laravel melihatnya (`hasFile()`=false) → respons "success" palsu tanpa foto tersimpan; 4 foto >8MB total membuat SELURUH POST gugur. Foto kecil lolos → gejala "kadang bisa, kadang tidak". Fix: `/etc/php/8.5/{fpm,cli}/conf.d/99-simpkb-uploads.ini` (64M/68M/256M) + validasi Laravel dinaikkan `max:5120→20480` + **guard 413** di `store_foto_kendaraan` (POST >2KB tanpa file = tolak dengan pesan jelas, bukan "success" palsu).
3. **HEIC (foto iPhone) ditolak client-side** (`allowedTypes` hanya jpeg/png/webp, tanpa pesan jelas). Fix: `image/heic/heif` diterima (validasi Laravel + JS), HEIC tidak dipadatkan client (kompresi canvas merusak HEIC), ekstensi tepat dikirim.

**Perbaikan tambahan yang ditemukan saat testing:** tombol Simpan foto hanya aktif untuk role `vendor/verifikator/penguji` — **superadmin tidak bisa upload foto** (`is_editable` di `PengujianController::edit`). Perilaku ini dipertahankan (by design), tapi dicatat: admin yang mencoba upload akan tidak melihat tombol sama sekali.

**Bukti Playwright (Chromium headless 160, browser nyata):** `staging-vps\uat-evidence\playwright\`
- `01_login_page.png` → login form, `02_after_login.png` → dashboard (login UI nyata ✓)
- `03_edit_page.png` → form pengujian terbuka, tombol Simpan ada
- `04_after_small.png` → upload 1 foto kecil (103KB) via UI: **HTTP 200**, preview tampil
- `05_after_mixed.png` → upload campuran 1 kecil + 3 besar (2.5MB, dikompresi client ke ~750KB): **HTTP 200, 4 file tersimpan, keempat preview tampil** (screenshot menunjukkan foto depan/belakang ter-render dari `/storage`)
- `run_log.txt` → log lengkap POST yang tertangkap + status preview

**Regresi curl (di luar browser):** T1 single 2.5MB ✓ (limit lama 2M akan membuangnya); T4 4×2.5MB=10MB total ✓ (limit lama 8M akan menggugurkan semua) — file terverifikasi di disk (www-data) + DB terisi path + web 200.

**Cleanup:** fixture foto (1 kendaraan/pendaftaran/pengujian, user uat_test, direktori foto) dihapus; count kembali persis pre-UAT (7311/9727/9788/969/725/23); app HTTP 200.

## 🔬 ADDENDUM 2: E2E PROOF RUN via Playwright (browser nyata) + UJI REKOM — 17:50–18:10 WIB

### A. Full-lifecycle E2E di browser nyata — 10/10 PASS, DATA DIBIARKAN (bukti permanen)
Seluruh alur dijalankan di Chromium nyata (Playwright): login UI → kendaraan via endpoint formal → **form `/newpendaftaran` diisi & disubmit via UI** → upload foto via UI (4 file: 1 kecil + 3×2,5MB) → 7 kartu sub-uji via UI → approval → **tombol Verifikasi via UI** → BAP PDF via sesi browser. Hasil: **10/10 jenis LULUS** (datapengujian idx 980–990), semua foto tersimpan + preview ter-render, BAP terunduh.
- **Data TIDAK dihapus** (sesuai permintaan): 10 kendaraan + 10 pendaftaran + 10 pengujian LULUS + 10 datapengujian + fotomentah + 10 direktori foto, marker `UAT-E2E-*`. Total DB kini: kendaraans 7322, pendaftarans 9739, pengujians 9800, fotomentah 736.
- Bukti: `staging-vps\uat-evidence\playwright-e2e\` (screenshot per tahap T1–T10, `bap_T1..T10*.pdf`, `e2e_proof.json`, `run_log*.txt`, `99_list_uat_e2e.png`).
- **Temuan form penting untuk pelatihan petugas:** dua field menjadi required mengikuti jenis layanan (toggle JS di form): `Nomor Surat Kehilangan` wajib untuk jenis grup CETAK_ULANG yang mengandung "hilang" (Cetak Hilang); `Area/Daerah` wajib untuk grup REKOM (Numpang Keluar, Mutasi Keluar). Pass-1 gagal di 3 jenis ini karena field tidak terisi — bukan bug aplikasi, validasi browser yang benar.

### B. Uji REKOM (Mutasi Keluar) — alur lengkap s.d. batas sistem kementrian
1. ✅ **Kendaraan baru** master data (`UAT-REKOM-*`).
2. ✅ **Daftar Baru s.d. selesai**: full lifecycle, verifikasi LULUS (dp idx 988).
3. ✅ **Daftar Rekom**: jenis Mutasi Keluar (grup REKOM), area **DISHUB KOTA BATU (KBATU, id 237)** — field area terisi otomatis wajib; antrean BB007; pengujian terbentuk (hasil=3, menunggu proses rekom).
4. ✅ **List Rekom → Lookup**: tombol aksi **hanya muncul untuk role verifikator** (lihat temuan C). Lookup memanggil **API kementrian sungguhan** (`ujiberkala-middle.kemenhub.go.id/api/v1/global`, prefix `lastexam`, nouji/status_penerbitan/area_code Tujuan). Respons kementrian: **HTTP 400, code 20, "Data Uji Tidak di temukan"** (wajar — nouji sintetis tidak terdaftar di sistem kementrian). UI menampilkan pesan tersebut; **tombol Proses tetap disabled** → `insertexam` TIDAK dikirim → tidak ada data uji coba yang masuk ke sistem kementrian (guard terbukti).
5. ⏳ **Proses/Diterima + preview surat**: baru mungkin dengan kendaraan sungguhan yang terdaftar di sistem kementrian (go-live produksi dengan data nyata). Alur UI-nya sendiri teruji sampai batas lookup.
6. ✅ **Cross-reference dokumentasi resmi** (`BLUe DOCUMENTATION\Dokumentasi API BLUe Middle.pdf`, §1.3–1.8 + §2.13 lastexam + §2.14 insertexam): kontrak response = `status` (true/false) + `code` (**00 sukses, 20 data tidak ditemukan, 05 error API**) + `message` + `data`. Temuan kita `code 20 "Data Uji Tidak di temukan"` = **kode documented "not found"** → guard aplikasi benar. **Probe read-only dengan nouji nyata Sept** (SM109105, BF79C241301, ML0156BT): kementrian balas `status:true, code:"00", message:"success"` + data exam lengkap `area_id 237 (KBATU)` → **integrasi VPS↔kementrian terproof dua arah** (gagal & sukses); 1 nouji lain timeout sesaat (app handle dgn Http::timeout 30 dpn pesan error). `status_penerbitan` 5/6 di kode cocok dgn tabel doc (§2.14). **insertexam sengaja TIDAK dijalankan** (transaksi bisnis nyata di sistem kementrian) — di produksi akan mengalir otomatis utk kendaraan Mutasi/Numpang Keluar sungguhan.
7. **Cara cek rekom sukses/gagal**: DB `pengujians.kemenhub_lastexam_result` (JSON lastexam+insertexam), `hasil_pengujian` 2=Diterima/1=Ditolak; log `laravel.log` entri "Kemenhub Global API request/response"; UI modal listrekom (viewSuccess "Proses Berhasil" / viewError "Data Gagal Diproses" + pesan kementrian / viewConfirm); preview surat hanya utk hasil=2.
- Bukti: `staging-vps\uat-evidence\playwright-rekom\` (screenshot form/list/modal/hasil lookup, `run_log.txt`, `run_log_step4.txt`).

### C. Temuan privilege/visibility (bukan bug, tapi penting untuk pelatihan & UAT petugas)
- **Tombol "Proses Rekom" di List Rekom** digantung `@menuPrivilege(15,'edit')`: role **penguji hanya view** → tombol tidak tampil; **verifikator** punya edit → tampil. Petugas penguji tidak akan pernah melihat tombol ini (by design).
- **Tombol upload/simpan foto** di form pengujian hanya untuk role `vendor/verifikator/penguji` — **superadmin tidak melihat tombol sama sekali**.
- **Record yang sudah diverifikasi (pic_verifikator terisi) terkunci**: semua tombol Simpan hilang, Verifikasi disabled, hanya Batalkan aktif; di list hanya ikon Lihat + Sinkron. Tombol "Batal Verifikasi" di list **dikomentari di kode** (bisa dibatalkan hanya dari tombol Batalkan di form).
- Ikon Ubah (pensil) di list hanya untuk hasil=3 dengan privilege edit menu 12; Cetak BAP di list hanya hasil=1 dengan privilege export.
- **FIX 15 Des 18:20 WIB — sel Aksi kosong untuk baris "Berlangsung"**: sebelumnya baris hasil=3 hanya punya pensil (di-gate `menuPrivilege(12,'edit')`) dan ikon Lihat hanya ada di cabang `@else` (hasil≠3) → role tanpa privilege 12-edit (admin, superadmin, vendor) melihat **sel Aksi kosong** di baris Berlangsung. Patch `listPengujian.blade.php`: ikon **Lihat kini selalu dirender** (aditif, tidak ada fungsi hilang) di kode lokal + VPS (`view:clear`). Verifikasi: 5/5 baris halaman 1 punya Lihat; baris hasil=3 punya Ubah+Lihat (uat_test/penguji). Untuk memberi pensil juga ke role admin/superadmin: ceklis privilege menu 12 via **Pengaturan Role** (UI), tanpa ubah kode.
- **GRANT 15 Des 18:4x WIB — role vendor = semua privilege** (keputusan user: "vendor bisa melakukan semuanya", opsi a termasuk delete): `roles.privileges` role 4 diisi 31 menu × {view,add,edit,delete,export} = true. Verifikasi sebagai `uat_vendor` (akun uji baru; password user vendor asli TIDAK diubah): baris hasil=3 punya **Ubah+Lihat**; baris hasil=1 punya **Cetak+Lihat**; listrekom punya tombol **Proses** (confirm-state); form pengujian (record belum terverifikasi) punya **foto-submit/prauji-submit/verifikasi-btn**; sidebar menampilkan Manajemen User & Pengaturan Role. Gate kode `is_editable` memang sudah memasukkan vendor → tidak perlu ubah kode. Catatan blast-radius: vendor kini bisa delete user/role (menu 28–30) dan memproses rekom — jika ingin dibatasi (opsi b: tanpa delete di 28–30), satu perintah SQL membalikkan. Role admin & superadmin TIDAK diubah sesuai keputusan; superadmin tetap paling terkunci (perlu ubah kode `is_editable` bila mau operasional).

## ✅ MATRIS HASIL — 10 JENIS PENDAFTARAN, FULL LIFECYCLE

Setiap jenis diuji dengan rantai lengkap: **kendaraan → pendaftaran (diterima) → antrean otomatis → pengujian otomatis → upload foto → 7 sub-uji (pra-uji, emisi, pit-lift, lampu, rem, kuncup, speedo) → approval penguji → verifikasi → datapengujian → fotomentah → BAP PDF**

| # | Jenis | Antrean | Sub-uji ×7 | Approval | Verifikasi | datapengujian | fotomentah | BAP PDF |
|---|---|---|---|---|---|---|---|---|
| 1 | Baru | AA001 | ✅ | ✅ | ✅ LULUS | ✅ idx 970 | ¹ | ✅ |
| 2 | Berkala | AA002 | ✅ | ✅ | ✅ LULUS | ✅ 971 | ✅ | ✅ |
| 3 | Cetak Rusak | AA003 | ✅ | ✅ | ✅ LULUS | ✅ 972 | ✅ | ✅ |
| 4 | Cetak Hilang | BB001 | ✅ | ✅ | ✅ LULUS | ✅ 973 | ✅ | ✅ |
| 5 | Numpang Keluar | BB002 | ✅ | ✅ | ✅ LULUS | ✅ 974 | ✅ | ✅ |
| 6 | Mutasi Keluar | BB003 | ✅ | ✅ | ✅ LULUS | ✅ 975 | ✅ | ✅ |
| 7 | Numpang Masuk | BB004 | ✅ | ✅ | ✅ LULUS | ✅ 976 | ✅ | ✅ |
| 8 | Mutasi Masuk | BB005 | ✅ | ✅ | ✅ LULUS | ✅ 977 | ✅ | ✅ |
| 9 | Ubah Bentuk | BB006 | ✅ | ✅ | ✅ LULUS | ✅ 978 | ✅ | ✅ |
| 10 | Ubah Sifat | BB007 | ✅ | ✅ | ✅ LULUS | ✅ 979 | ✅ | ✅ |

¹ Type 1 diverifikasi sebelum fix bug ordering FotoMentah (fotomentah 0 row); type 2–10 setelah fix → semua tersimpan.

**Uji tambahan:**
- ✅ **Kendaraan baru via form formal** (`POST /kendaraan`, 10 kendaraan): validasi 40+ field, FK ke Data* lookup, pembuatan otomatis spesifikasi_kendaraans + uraian_sumbu_kendaraans + sertifikasi_kendaraans — semua berhasil (HTTP 302 + record lengkap).
- ✅ Halaman laporan (`/laporanpelayanan` + export Excel) 200 setelah fix Blade.
- ✅ Kartu Induk PDF 200 (%PDF valid).
- ✅ Verifikasi LULUS benar-benar meng-update `tanggal_mati_uji` (+6 bulan) dan membuat record `datapengujian` (idx 970–979) + blob foto mentah `fotomentah`.

## 🔧 Bug KODE NYATA yang ditemukan & diperbaiki selama UAT

Empat bug ini diperbaiki di kode lokal **dan** di-deploy ke VPS. **Penting: saat rescue kode produksi dari server lama, pastikan fix ini ikut dibawa** (atau verifikasi sudah ada di kode produksi yang lebih baru):

1. **`pelayanan.blade.php`** — directive `@json()` multi-baris dengan nested `array_merge` gagal dikompilasi Blade → halaman `/laporanpelayanan` 500. Fix: parameter dihitung di blok `@php`, `@json` satu baris.
2. **`DataPengujian.php` (store & put)** — pola `(int)$obj->prop ?? "0"` : cast `(int)` dievaluasi lebih dulu sehingga `??` tidak menyelamatkan → *read property on null* saat kendaraan tanpa spesifikasi/kemampuan/sumbu (8 baris: jbb, jbkb, jbi, jbki, mst, tempat_duduk, daya_angkut_barang, berat_kosong). Fix: `(int)($obj->prop ?? 0)`.
3. **`PengujianController.php::export_bap`** — `User::find(pic_verifikator)->penguji_id` tanpa null guard → BAP pengujian yang belum diverifikasi = 500. Fix: guard `(int)($ms_user->penguji_id ?? 0)`.
4. **`PengujianController.php::verifikasi`** — `FotoMentah::store($data)` dipanggil SEBELUM alias `$data->kendaraans` di-set → foto mentah tidak pernah tersimpan via jalur verifikasi baru (silent, hanya log). Fix: pindah assignment alias sebelum panggilan. Setelah fix: fotomentah 1 row per pengujian ✅.

## 📐 Deviasi skema yang dibuat saat UAT (terdokumentasi)

1. `kendaraans.nomor_uji / nomor_kendaraan / nomor_rangka` → dilonggarkan ke NULL (jalur kode lama membuat kendaraan minimal; data produksi 7311/7311 terisi — tanpa dampak).
2. `datapengujian.statuspenerbitan` varchar(1) → **varchar(3)**: kode lama menulis `jenis_pengujian_id` mentah ("10" untuk Ubah Sifat = 2 char, meluap varchar(1)). Kode produksi kemungkinan memetakan dengan benar — rekonsiliasi saat rescue.

## 🔍 Temuan semantics produksi (untuk referensi pengembangan)

- `hasil_*` = **tinyint**: `2` = LULUS, `1` = TIDAK LULUS (data Sept: pra_uji {2:9245, 1:142}); `hasil_pengujian`: {2:8296 lulus, 1:1045, 3:448}.
- Verifikasi LULUS mensyaratkan **semua penguji approve** (`persetujuan_penguji` JSON di baris pengujian); alur: sub-uji (set pic) → `approval/initialize` → `approval/update status=approved` → `verifikasi`. Ada endpoint `approval/refresh` (reset auto-approved — pakai hati-hati).
- Nomor antrean: prefiks AA (jenis 1–3) / BB (jenis 4–10), inkremental per hari.
- **Kode lokal lebih tua dari kode produksi** (79 vs 96 migrasi; string vs tinyint; minimal-kendaraan path; mapping statuspenerbitan) → rescue kode deploy dari server lama tetap prioritas.

## 🧹 Cleanup & Integritas

- 10 kendaraan, 10 pendaftaran, 10 antrean, 10 pengujian, 10 datapengujian, 9 fotomentah, 10 direktori foto, user uat_test — **SEMUA DIHAPUS**.
- Leftover check: 0/0/0. Count kembali persis pre-UAT: kendaraans 7311, pendaftarans 9727, pengujians 9788, datapengujian 969, fotomentah 725, users 23, queues 2893.
- App tetap HTTP 200. Activity log berisi jejak UAT (dibiarkan sebagai audit trail).

## 📎 Bukti
Folder `uat-evidence\`:
- `uat3_bap_1.pdf` … `uat3_bap_10.pdf` — BAP hasil verifikasi kelulusan ke-10 jenis
- `uat_bap_september_real_data.pdf` — BAP dari record produksi asli (Sept)
- `uat_kartu_induk.pdf` — Kartu Induk kendaraan

## Kesimpulan
**Seluruh alur SIM PKB dari pendaftaran s.d. selesai (LULUS) berfungsi di server baru untuk SEPULUH JENIS LAYANAN**, termasuk pembuatan kendaraan baru, antrean, foto, tujuh sub-uji, approval berjenjang, verifikasi, publikasi datapengujian, foto mentah, dan BAP PDF. Sistem siap UAT lapangan oleh petugas.