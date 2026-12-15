#!/bin/bash
# READ-ONLY resolver for Playwright E2E proof run (no writes, no deletes)
# mode MARKER (nomor_mesin) -> single JSON; mode LIST -> all UAT-E2E rows JSON
MODE="$1"
if [ "$MODE" = "LIST" ]; then
  mysql -N sim_pkb -e "
  SELECT JSON_ARRAYAGG(JSON_OBJECT(
    'jenis_id', p.jenis_pengujian_id,
    'jenis', jp.name,
    'plate', k.nomor_kendaraan,
    'nomor_uji', k.nomor_uji,
    'mesin', k.nomor_mesin,
    'pemilik', k.nama_pemilik,
    'pendaftaran_id', p.id,
    'pengujian_id', pg.id,
    'queue', (SELECT CONCAT(IFNULL(q.type,''),IFNULL(q.queue_number,'')) FROM queues q WHERE q.pendaftaran_id=p.id ORDER BY q.id DESC LIMIT 1),
    'hasil_pra_uji', pg.hasil_pra_uji,
    'hasil_emisi', pg.hasil_uji_emisi,
    'hasil_pit_lift', pg.hasil_uji_pit_lift,
    'hasil_lampu', pg.hasil_uji_lampu,
    'hasil_rem', pg.hasil_uji_rem,
    'hasil_kuncup', pg.hasil_uji_kuncup,
    'hasil_speedo', pg.hasil_uji_speedo,
    'hasil_final', pg.hasil_pengujian,
    'pic_verifikator', pg.pic_verifikator,
    'tgl_mati_uji', k.tanggal_mati_uji,
    'dp_idx', pg.data_pengujian_idx,
    'fotomentah_rows', (SELECT COUNT(*) FROM fotomentah f WHERE f.nouji=k.nomor_uji),
    'foto_depan', pg.foto_depan,
    'foto_belakang', pg.foto_belakang,
    'foto_kiri', pg.foto_kiri,
    'foto_kanan', pg.foto_kanan
  ))
  FROM kendaraans k
  JOIN pendaftarans p ON p.kendaraan_id=k.id
  LEFT JOIN pengujians pg ON pg.pendaftaran_id=p.id
  LEFT JOIN jenis_pengujians jp ON jp.id=p.jenis_pengujian_id
  WHERE k.nomor_mesin LIKE 'UAT-E2E-MES-%'
  ORDER BY p.jenis_pengujian_id;"
  exit 0
fi
mysql -N sim_pkb -e "
SELECT JSON_OBJECT(
  'kendaraan_id', k.id,
  'pendaftaran_id', p.id,
  'pengujian_id', pg.id,
  'hasil_final', pg.hasil_pengujian,
  'pic_verifikator', pg.pic_verifikator,
  'dp_idx', pg.data_pengujian_idx,
  'queue', (SELECT CONCAT(IFNULL(q.type,''),IFNULL(q.queue_number,'')) FROM queues q WHERE q.pendaftaran_id=p.id ORDER BY q.id DESC LIMIT 1)
) FROM kendaraans k
LEFT JOIN pendaftarans p ON p.kendaraan_id=k.id
LEFT JOIN pengujians pg ON pg.pendaftaran_id=p.id
WHERE k.nomor_mesin='$MODE'
ORDER BY p.created_at DESC LIMIT 1;"
