# LAPORAN MIGRASI SERVER SIM PKB KOTA BATU
**Tanggal:** 15 Desember 2026, selesai ±16:55 WIB
**Pelaksana:** Tim Estro Hutama (bantuan AI-agent)
**Status: ✅ MIGRASI SELESAI — sistem aktif di server baru**

---

## 1. Ringkasan Eksekutif

SIM PKB Kota Batu dipindahkan dari server Biznet (`103.103.22.72`, mengalami gangguan fatal) ke VPS baru Jagoan Hosting (`103.157.96.199`). Sistem **AKTIF dan dapat diakses** di:

> **http://103.157.96.199/** — terverifikasi HTTP 200 dari jaringan eksternal, judul "SIM PKB v2.1 By Estro Hutama"

Data yang dipulihkan berasal dari backup lokal terakhir: **11 September 2026** (65 tabel) + **2 Juni 2026** (foto mentah & data blob yang tidak termuat di export September). Server lama masih belum bisa dijangkau (butuh tindakan Biznet) — data Okt–Des 2026 dan foto hasil upload hanya bisa dipulihkan bila server lama di-reboot/di-snapshot oleh Biznet.

## 2. Latar Belakang

- Server produksi Biznet mengalami hang level-OS: TCP acceptNormal tetapi semua layanan (SSH/HTTP/MySQL) tidak merespons — kondisi khas disk penuh / I/O hang / kehabisan memori.
- Tidak dapat diakses secara jaringan sama sekali → strategi beralih ke **pemulihan berbasis backup lokal** + rescue parsial.
- VPS baru dibeli: Jagoan Hosting, IP 103.157.96.199, Ubuntu 26.04 LTS, 2 vCPU, 2 GB RAM (+2 GB swap dibuat manual), disk 38 GB.

## 3. Infrastruktur Baru

| Komponen | Detail |
|---|---|
| OS | Ubuntu 26.04 LTS, timezone Asia/Jakarta |
| Web server | Nginx (port 80, `client_max_body_size 64m`) |
| PHP | 8.5.4 FPM (ondrej PPA tidak punya 8.4 untuk resolute; dependensi ter-lock dipasang dengan `--ignore-platform-req=php` — teruji render normal) |
| Database | MySQL 8.4.13, `innodb_strict_mode=OFF` (diperlukan skema legacy), bind 127.0.0.1 saja |
| App | Laravel 12.14.1 di `/var/www/simpkb`, composer `--no-dev`, asset Vite ter-build |
| Queue worker | Supervisor (terpasang, **ON HOLD** — lihat §7) |
| Scheduler | Cron (terpasang, **ON HOLD** — lihat §7) |
| Backup | Otomatis tiap 02:30 WIB: `/var/backups/simpkb` (retensi 14 hari) + salinan bulanan 12 bulan. **Teruji: dump 296 MB (gzip) sukses** |
| Keamanan | UFW (hanya 22/80/443), fail2ban aktif, MySQL tidak terekspos |
| Kredensial | Password DB app: `/root/migration/db_credentials.txt` (chmod 600) di VPS; konfigurasi app: `/var/www/simpkb/.env` |

## 4. Proses Migrasi & Permasalahan yang Diatasi

1. **Diagnosa server lama** — TCP hidup, layanan mati; rescue jaringan tidak mungkin → pakai backup lokal.
2. **Konflik PHP 8.5 vs dependensi** — `sabberworm/php-css-parser` (dompdf) membatasi ≤8.4 → install dengan ignore platform req; aplikasi terverifikasi jalan normal.
3. **Error 1118 "Row size too large"** — tabel legacy (`datarfid`, `datapengujian_v1`) memiliki total varchar >65535 byte dalam utf8mb4 → `innodb_strict_mode=OFF` + samakan charset dengan produksi (11 tabel latin1).
4. **Schema drift besar** — DB produksi punya 96 migrasi vs 79 di kode lokal; skema hasil `artisan migrate` ≠ skema produksi → **rebuild skema penuh dari dump produksi** (`database/sim_pkb.sql`, 66 tabel, charset persis produksi) + pulihkan tabel `migrations` (96 baris) dari backup CSV → `artisan migrate`: "Nothing to migrate" ✅. Hanya 1 kolom benar-benar kurang (`pengujians.kemenhub_api_log`, semua NULL) → ditambahkan.
5. **Bug artifact CRLF** di pre-check (kolom terakhir CSV ber-`\r`) → 57 "drift" palsu hilang; pre-check final: **58/58 tabel cocok**.
6. **Kolom JSON menolak empty string** (`pengujians.persetujuan_penguji`) → converter memetakan `''`→`NULL` untuk kolom JSON. **pengujians 9788 baris termuat ✅**.
7. **Export CSV Navicat menghancurkan kolom blob** (byte binary diganti U+FFFD; 47–52% isi file) → kolom blob (`fotodepansmall` dll. di datarfid/datapengujian/datapengujian_v1) di-NULL-kan saat import; data blob dipulihkan dari **export SQL Juni** yang masih utuh.
8. **Export SQL Juni ternyata terpotong (truncated)** — berakhir di tengah statement → skrip rebuild menyimpan hanya baris lengkap: **fotomentah 725 baris (blob foto utuh)**, **datapengujian 969 baris**, **penguji 1 baris (MUHAIMIN + tanda tangan utuh)**. Baris terpotong didokumentasikan (DG2128K, HERI-June).
9. **penguji NOT NULL blob** — 4 penguji September (HERI, CHAMIDAH, DEDI, ANDREY) direkonstruksi dari CSV dengan blob kosong `''` (tanda tangan perlu upload ulang), idx asli dipertahankan; idx MUHAIMIN dikembalikan ke 1219 agar `users.penguji_id` tetap tertaut.
10. **Backup terverifikasi** — grant PROCESS menghilangkan warning mysqldump; dump pertama 296 MB sukses.

## 5. Inventaris Data Final (baris terverifikasi)

| Tabel | Baris | Sumber |
|---|---|---|
| kendaraans | 7.311 | Sept 2026 |
| pendaftarans | 9.727 | Sept 2026 |
| pengujians | 9.788 | Sept 2026 |
| sertifikasi_kendaraans | 7.312 | Sept 2026 |
| spesifikasi_kendaraans | 7.312 | Sept 2026 |
| uraian_sumbu_kendaraans | 7.312 | Sept 2026 |
| kemampuan_kendaraans | 6.519 | Sept 2026 |
| datapengujian_v1 | 5.827 | Sept 2026 |
| activity_logs | 39.063 | Sept 2026 |
| kodewilayah | 476 · DataVarianType 8.242 · VarianData 8.360 · DataSubVehicle 426 · DataBrand 660 · DataArea 546 | Sept 2026 |
| users | 23 · roles 5 · menus 11 | Sept 2026 |
| datapengujian | 969 | **Juni 2026** (SQL utuh) |
| fotomentah (foto mentah) | 725 — semua dengan blob | **Juni 2026** (SQL utuh) |
| penguji | 5 (1 dgn tanda tangan utuh) | Juni+Sept rekonstruksi |
| kepaladinas | 1 (tanpa gambar tanda tangan) | Rekonstruksi manual |
| whatsapp_settings / vendor_settings | 1 / 1 | Sept 2026 (kredensial gateway ikut) |

## 6. Kesenjangan Data (hanya bisa dipulihkan dari server lama via Biznet)

1. **Transaksi Okt–Des 2026** (pendaftaran/pengujian/sertifikat baru) — backup terakhir 11 Sept.
2. **Foto compressed `storage/app/public`** — seluruhnya ada di server lama.
3. **datarfid (2.943 baris)** — CSV Sept tidak terurai (blob); tidak ada export SQL Juni. RFID mungkin perlu registrasi ulang.
4. **direktur (1 baris)** — blob rusak, tidak ada sumber lain.
5. **Tanda tangan digital**: kepaladinas + 4 penguji (CHAMIDAH, DEDI, ANDREY, HERI) → **upload ulang via menu admin aplikasi**.
6. **Detail hasil uji (datapengujian) Jun–Sept** — hanya ada per Juni.
7. **`.env` produksi**: kredensial API Dishub/Kemenhub (saat ini **mode mock**), SMTP (saat ini `log`), konfigurasi mail.

> **Tindakan penting: hubungi Biznet** untuk reboot/console/snapshot `103.103.22.72`. Jika disk berhasil diselamatkan, item 1–4 & 7 bisa dipulihkan (perintah darurat sudah siap di §9).

## 7. Checklist Go-Live (menunggu persetujuan)

- [ ] **UAT** oleh petugas: login → pendaftaran → pengujian → cetak sertifikat PDF → cek WA (gunakan nomor TEST dulu).
- [ ] Upload ulang tanda tangan: kepaladinas + 4 penguji (menu admin).
- [ ] Start worker & scheduler (BARU jika UAT lolos):
  `supervisorctl start simpkb-worker:*` lalu uncomment baris `schedule:run` di `crontab -e`.
  **Alasan hold:** data `wa_vehicle_reminders` (212 baris, tanggal Sept) + kredensial gateway produksi aktif → bila worker menyala, WA reminder kadaluarsa bisa terkirim ke nomor asli.
- [ ] Isi kredensial Dishub API dari `.env` lama (bila ditemukan) → `DISHUB_API_MODE=live` → `php artisan config:cache`. Jika API memfilter IP, daftarkan IP baru `103.157.96.199` ke Dephub.
- [ ] Sosialisasi URL baru ke UPT/Dishub: **http://103.157.96.199** (dan perbarui konfigurasi perangkat lokal/RFID/printer yang menunjuk IP lama).

## 8. Tindak Lanjut Keamanan

- [ ] **Ganti password root kedua VPS** (terlanjur dibagikan via chat) — VPS baru: panel Jagoan / `passwd root`; setelah rescue, server lama juga.
- [ ] Disarankan: auth SSH key-only + ganti port SSH (opsional).
- [ ] Saat server lama hidup kembali: **tutup akses publik port 3306** (saat ini terbuka!).
- [ ] Pertimbangkan upgrade plan VPS bila beban naik (RAM 2 GB cukup untuk saat ini, swap 2 GB aktif).

## 9. Runbook Singkat (di VPS 103.157.96.199)

```bash
# Status layanan
systemctl status nginx mysql php8.5-fpm supervisor fail2ban
supervisorctl status                      # worker queue (saat ini stop)
crontab -l                                # backup 02:30 + scheduler (hold)

# Log
tail -f /var/log/nginx/simpkb.error.log
tail -f /var/www/simpkb/storage/logs/laravel.log   # (log lama: laravel.log.pre-migration)
tail -f /var/log/simpkb-backup.log
tail -f /var/log/simpkb-worker.log

# Backup manual
bash /root/migration/setup_backup.sh      # hasil: /var/backups/simpkb/

# RESTORE backup (bila perlu)
gunzip -c /var/backups/simpkb/simpkb_YYYYMMDD_HHMM.sql.gz | mysql sim_pkb

# Darurat: rescue server lama bila Biznet menghidupkannya
# (di server lama, sebagai root):
mysqldump -u<dbuser> -p --single-transaction sim_pkb > /root/rescue_sim_pkb_$(date +%F).sql
tar czf /root/rescue_storage.tgz -C /var/www/nama_app storage/app/public   # sesuaikan path app
# lalu transfer keluar & merge: data Okt-Des + foto + .env produksi
```

## 10. Inventaris Berkas

**Lokal — `SIM PKB 2027\Migration server\`:**
- `MIGRATION_STATUS.md` — status ringkas
- `staging-vps\` — semua skrip & artefak migrasi: `setup_phase2.sh`, `install_php84.sh`, `deploy_simpkb.sh`, `finish_deploy.sh`, `finish_rest.sh`, `fix_strict.sh`, `fix_schemas.sh`, `extract_missing.sh`, `check_columns.sh`, `import_data.sh`, `csv2sql.py` (converter Navicat CSV→SQL), `rebuild_june.py`, `fixup_batch.sh`, `fixup2.sh`, `penguji_rebuild.py`, `manual_fixes.sql`, `penguji_sept_rebuilt.sql`, `penguji_fix.sql`, `setup_backup.sh`, `smoke_test.sh`, `final_check.sh`, `grant_process.sh`, `diag_migrate.sh`, `debug_import.sh`, `inspect_june*.py`, `sample_cols.py`, `env-production.template`, `sim-pkbv2-code.tar.gz`, `september_csv_20260911.tar.gz`

**VPS — `/root/migration/`:** semua skrip di atas + `september_csv_20260911.tar.gz`, `csv_src/` (CSV terekstrak), `sql_out/` + `sql_fix/` (hasil konversi), `fotomentah_june2026*.sql`, `datapengujian_june2026*.sql`, `penguji_june2026*.sql`, `sim_pkb.sql` (dump skema produksi), `db_credentials.txt` (600), `deploy.log`, `import.log`, `fixup*.log`.

**VPS — `/var/www/simpkb/`:** kode aplikasi + `.env`.

---
*Dokumen ini dibuat sebagai bagian dari proses migrasi server SIM PKB Kota Batu, 15 Desember 2026.*