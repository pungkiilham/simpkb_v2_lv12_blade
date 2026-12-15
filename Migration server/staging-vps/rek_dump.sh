#!/bin/bash
mysql -N sim_pkb -e "SELECT CONCAT(jp.name,' | pg=',pg.id,' | hasil=',IFNULL(pg.hasil_pengujian,'NULL'),' | kemenhub=',IFNULL(LEFT(pg.kemenhub_lastexam_result,80),'NULL'),' | tgl_uji=',p.tanggal_uji,' | area=',IFNULL(p.area_id,'-')) FROM pendaftarans p JOIN kendaraans k ON k.id=p.kendaraan_id LEFT JOIN pengujians pg ON pg.pendaftaran_id=p.id LEFT JOIN jenis_pengujians jp ON jp.id=p.jenis_pengujian_id WHERE k.nomor_mesin='UAT-REKOM-MES-001' ORDER BY p.created_at;"
echo REK_DUMP_DONE
