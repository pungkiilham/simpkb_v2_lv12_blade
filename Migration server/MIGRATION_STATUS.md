# SIM PKB Migration — FINAL STATUS
**Completed:** 15 Dec 2026 ~16:55 WIB
**Full report:** `LAPORAN_MIGRASI_SERVER_SIM_PKB.md` (same folder)

## ✅ MIGRATION COMPLETE — SYSTEM LIVE
- **URL:** http://103.157.96.199/ — external HTTP 200 verified ("SIM PKB v2.1 By Estro Hutama")
- **VPS:** Jagoan 103.157.96.199 — Ubuntu 26.04, nginx + PHP 8.5-FPM + MySQL 8.4.13, UFW/fail2ban hardened
- **Schema:** rebuilt from prod dump (66 tables, exact prod charsets), 96-row migrations table restored, pre-check 58/58 pass
- **Data:** Sept 11 2026 core data (kendaraans 7311, pendaftarans 9727, pengujians 9788, sertifikasi 7312, users 23…) + June 2 2026 blob rescue (fotomentah 725 raw photos w/ intact blobs, datapengujian 969, penguji MUHAIMIN w/ signature)
- **Backups:** daily 02:30 WIB, tested OK (296 MB gz), 14-day + monthly retention
- **WA worker & scheduler:** installed but ON HOLD until go-live approval (stale Sept WA reminders + live gateway creds = blast risk)

## ✅ UAT COMPLETE v2 (15 Dec 2026) — FULL E2E, ALL 10 JENIS PASSED
Every jenis (Baru→Ubah Sifat) driven end-to-end: kendaraan → pendaftaran → queue → auto-pengujian → foto → 7 sub-flows → approval → verifikasi LULUS → datapengujian + fotomentah → BAP PDF. 4 real code bugs found & fixed (blade @json compile, null-unsafe (int)?? casts ×8 lines, export_bap null guard, FotoMentah ordering). Schema deviations documented (kendaraan nullable cols, statuspenerbitan varchar(3)). All test data cleaned — DB byte-identical to pre-UAT counts. Evidence: uat-evidence/ (12 PDFs). Full report: LAPORAN_UAT_PENGUJIAN.md.

## ✅ FOTO UPLOAD INVESTIGATION COMPLETE (15 Dec 2026, addendum)
"Sering tidak upload" diagnosis: (1) `public/storage` symlink missing on deploy → every photo URL 404 → "upload ulang" loop (FIXED: storage:link); (2) PHP defaults 2M/8M silently dropped big photos with FALSE success (FIXED: ini 64M/68M + Laravel max 20480 + 413 guard); (3) HEIC/iPhone rejected client-side (FIXED: heic/heif allowed, uncompressed passthrough). Proven via Playwright real-browser E2E (small + mixed 1-small-3-large uploads: HTTP 200, previews render) + curl regressions (2.5MB single, 10MB total). Note: upload button only visible for roles vendor/verifikator/penguji (superadmin cannot upload — by design). Evidence: staging-vps/uat-evidence/playwright/ (5 screenshots + run log). Fixtures cleaned; DB pre-UAT counts restored.

## ✅ PLAYWRIGHT E2E PROOF RUN 10/10 + REKOM TEST (15 Dec 2026, ~18:10 WIB)Full-lifecycle E2E in real Chromium, ALL 10 JENIS LULUS (dp idx 980-990), **DATA KEPT as permanent proof** (10 kendaraan+pendaftaran+pengujian+datapengujian+fotomentah+photo dirs, markers UAT-E2E-*; totals now 7322/9739/9800/736). Form required-fields learned: nosuratkehilangan wajib utk Cetak Hilang; area wajib utk grup REKOM. REKOM test: kendaraan baru → daftar Baru LULUS (dp 988) → daftar Mutasi Keluar (area KBATU, queue BB007) → listrekom: tombol aksi HANYA untuk verifikator (menu 15 edit; penguji view-only — by design) → Lookup memanggil API kementrian sungguhan → respons 400 code 20 "Data Uji Tidak di temukan" (nouji sintetis) → Proses tetap disabled (guard terbukti, tidak ada insertexam ke kementrian). Proses/Diterima+surat butuh kendaraan terdaftar di sistem kementrian (go-live). Evidence: staging-vps/uat-evidence/playwright-e2e/ + playwright-rekom/. Users kept: uat_test (penguji), uat_ver (verifikator), uat_vendor (vendor, created 18:4x for privilege verification), pw Uat#Migrasi2026!.

## ✅ ROLE PRIVILEGE WORK (15 Dec 2026, ~18:45 WIB)
User edited roles via Pengaturan Role UI (admin 18:27, penguji 18:30 — incl. giving penguji Rekom edit; vendor 18:31 — partial). Reviewed + completed: **role vendor granted ALL 31 menus × 5 privileges** (user decision "vendor bisa melakukan semuanya", incl. delete; one-SQL revert to option-b available). Verified as uat_vendor: Ubah/Cetak/Proses-Rekom/Simpan buttons all render. `listPengujian.blade.php` patched so Lihat icon always renders (fixes empty Aksi cell for Berlangsung rows). admin/superadmin left untouched per decision (superadmin still needs a code change to `is_editable` to operate pengujian forms).

## ⏳ Pending (needs user/staff)
1. UAT with staff (login → pendaftaran → pengujian → sertifikat PDF → WA with TEST number)
2. Re-upload signatures: kepaladinas + 4 penguji (admin menu)
3. Go-live: `supervisorctl start simpkb-worker:*` + uncomment scheduler cron
4. Dishub API creds (mock mode until recovered) + possible IP registration at Dephub
5. **Contact Biznet re old server 103.103.22.72** (reboot/console/snapshot) — only path to: Oct–Dec data, storage photos, datarfid (2943 rows), direktur, prod .env
6. Security: rotate both servers' root passwords (shared in chat); close old server's public 3306 when alive

## Key locations (VPS)
- App: `/var/www/simpkb` (+ `.env`)
- DB creds: `/root/migration/db_credentials.txt` (600)
- Migration scripts/artifacts: `/root/migration/`
- Backups: `/var/backups/simpkb/` (+ `/var/backups/simpkb-monthly/`)
- Logs: `laravel.log.pre-migration` (old errors archived)