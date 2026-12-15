import csv, sys, os

csv.field_size_limit(10 ** 9)
SEP = r'D:\ESTRO HUTAMA\Project Estro\DISHUB & BPTD\DISHUB Kota Batu\Firmware SIM PKB\Database SIM PKB Batu\2026\DB Backup September 2026\penguji_202609111017_simpkbbatuv2.csv'
STAGING = r'D:\ESTRO HUTAMA\Project Estro\DISHUB & BPTD\DISHUB Kota Batu\SIM PKB 2027\Migration server\staging-vps'
OUT = os.path.join(STAGING, 'penguji_sept_rebuilt.sql')

sys.stdout.reconfigure(encoding='utf-8', errors='replace')


def esc(s):
    return s.replace('\\', '\\\\').replace("'", "''")


rows = []
with open(SEP, encoding='utf-8', errors='replace', newline='') as f:
    r = csv.reader(f, delimiter=';', quotechar='"')
    hdr = next(r)
    print('HEADER (%d):' % len(hdr), hdr)
    for row in r:
        if len(row) < 10:
            continue
        rows.append(row)
print('data rows:', len(rows))

out = open(OUT, 'w', encoding='utf-8')
out.write('SET NAMES utf8mb4;\n')
n = 0
for row in rows:
    idx, nama, nrp, pangkat = row[0].strip(), row[1].strip(), row[2].strip(), row[3].strip()
    tail = row[-5:]  # kodewilayah, verifikasi, flag_tandatangan_aktif, flag_aktif, id_pegawai
    kw, ver, ftt, fa, idp = (t.strip() for t in tail)
    if nama.upper().startswith('MUHAIMIN'):
        print('SKIP (June rebuild has intact signatures):', idx, nama[:40])
        continue
    idval = idp if idp.isdigit() else 'NULL'
    out.write(
        "INSERT INTO penguji (idx,nama,nrp,pangkat,tandatangan,tandatangan2,tandatangan3,"
        "kodewilayah,verifikasi,flag_tandatangan_aktif,flag_aktif,id_pegawai) VALUES "
        "(%s,'%s','%s','%s','','','','%s','%s','%s','%s',%s);\n" % (
            idx if idx.isdigit() else 'NULL', esc(nama), esc(nrp), esc(pangkat),
            esc(kw), esc(ver), esc(ftt), esc(fa), idval))
    n += 1
    print('ROW %s | %s | %s | %s | tail: kw=%s ver=%s... ftt=%s fa=%s idp=%s' % (
        idx, nama[:35], nrp, pangkat[:25], kw, ver[:10], ftt, fa, idp or '(empty)'))
out.write('SET FOREIGN_KEY_CHECKS=1;\n')
out.close()
print('wrote %d rows -> %s (%d bytes)' % (n, OUT, os.path.getsize(OUT)))