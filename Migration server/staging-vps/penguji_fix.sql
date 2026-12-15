-- penguji_fix.sql — apply AFTER penguji_june_fixed.sql + penguji_sept_rebuilt.sql
-- June's MUHAIMIN INSERT has no explicit idx; September prod had idx=1219 and
-- users.penguji_id references it. Restore the original PK so links stay intact.
UPDATE penguji SET idx = 1219 WHERE nama LIKE 'MUHAIMIN%' AND idx <> 1219;
SELECT idx, nama, nrp, pangkat, kodewilayah, flag_tandatangan_aktif, flag_aktif, id_pegawai,
       (tandatangan IS NOT NULL) AS has_sig
FROM penguji ORDER BY idx;