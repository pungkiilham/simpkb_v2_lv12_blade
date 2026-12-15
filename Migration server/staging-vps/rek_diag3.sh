#!/bin/bash
set -u
echo "=== raw SQL mirror of the controller query ==="
mysql -N sim_pkb -e "SELECT COUNT(*) FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN jenis_pengujians jp ON jp.id=p.jenis_pengujian_id WHERE p.tanggal_uji='2026-12-15' AND jp.\`group\`='REKOM';"
echo "=== same without date filter ==="
mysql -N sim_pkb -e "SELECT COUNT(*) FROM pengujians pg JOIN pendaftarans p ON p.id=pg.pendaftaran_id JOIN jenis_pengujians jp ON jp.id=p.jenis_pengujian_id WHERE jp.\`group\`='REKOM';"
echo "=== eloquent replicate (tinker) ==="
cd /var/www/simpkb
php artisan tinker --execute='
$c1 = App\Models\Pengujian::whereHas("pendaftaran", function ($q) { $q->where("tanggal_uji", "2026-12-15")->whereHas("jenisPengujian", function ($q2) { $q2->where("group", "REKOM"); }); })->count();
echo "eloquent_count=$c1\n";
$p = App\Models\Pengujian::find("39937bfb-2bd3-4635-ab8e-444404ef3689");
echo "pg_found=" . ($p ? "yes" : "no") . "\n";
if ($p) {
  echo "pg_pendaftaran=" . ($p->pendaftaran_id ?? "NULL") . "\n";
  $pd = $p->pendaftaran;
  echo "pd_found=" . ($pd ? "yes" : "no") . " tgl_uji=" . ($pd->tanggal_uji ?? "NULL") . " jenis=" . ($pd->jenis_pengujian_id ?? "NULL") . "\n";
  if ($pd) { $jp = $pd->jenisPengujian; echo "jp=" . ($jp ? $jp->name . " group=" . $jp->group : "NULL") . "\n"; }
}
'
echo REKDIAG3_DONE
