-- manual_fixes.sql — applied AFTER the September CSV import
-- kepaladinas: single row recovered from the corrupted Sept CSV export.
-- The 'tandatangan' (signature) BLOB was mangled by Navicat's CSV export
-- (bytes replaced with U+FFFD) and is NOT recoverable from any local backup
-- (June CSV = same corruption; June SQL = 0 bytes). Trailing columns
-- (kodewilayah, verifikasi, flags) survived at the end of the row and are restored.
-- ACTION REQUIRED: office must re-upload the Kepala Dinas signature image
-- via the app's admin UI so certificates render with the signature.
SET NAMES utf8mb4;
INSERT IGNORE INTO kepaladinas
  (idx, nama, nip, pangkat, tandatangan, tandatangan2, tandatangan3,
   kodewilayah, verifikasi, flag_tandatangan_aktif, flag_aktif)
VALUES
  (655, 'HENDRY SUSENO, SP, MM', '19700716 199303 1 002', 'Pembina Tingkat I - IV/b',
   NULL, NULL, NULL, 'KBATU', 'ac958fecf767c744c79fba6de9a9ab14558ecd29', '1', '1');