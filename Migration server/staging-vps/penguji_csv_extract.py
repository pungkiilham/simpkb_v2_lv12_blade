import csv, sys
csv.field_size_limit(10 ** 9)
sys.stdout.reconfigure(encoding='utf-8', errors='replace')
p = r'D:\ESTRO HUTAMA\Project Estro\DISHUB & BPTD\DISHUB Kota Batu\Firmware SIM PKB\Database SIM PKB Batu\2026\DB Backup September 2026\penguji_202609111017_simpkbbatuv2.csv'
with open(p, encoding='utf-8', errors='replace', newline='') as f:
    r = csv.reader(f, delimiter=';', quotechar='"')
    hdr = next(r)
    print('HEADER (%d cols):' % len(hdr), hdr)
    for i, row in enumerate(r):
        print('ROW %d: nfields=%d' % (i, len(row)))
        print('  first4:', row[:4])
        print('  last6:', row[-6:])