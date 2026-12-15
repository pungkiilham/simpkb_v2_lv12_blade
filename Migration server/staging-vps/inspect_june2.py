import os

JUN = r'D:\ESTRO HUTAMA\Project Estro\DISHUB & BPTD\DISHUB Kota Batu\Firmware SIM PKB\Database SIM PKB Batu\2026\DB Backup June 2026'

def scan(name, targets):
    path = os.path.join(JUN, name)
    with open(path, 'rb') as f:
        ln = 0
        last = b''
        for raw in f:
            ln += 1
            if ln in targets:
                print('%s line %d len=%d' % (name[:12], ln, len(raw)))
                print('   head:', raw[:130].decode('utf-8', 'replace'))
                print('   tail:', raw[-90:].decode('utf-8', 'replace'))
            last = raw
        print('%s TOTAL LINES: %d | last line len: %d' % (name[:12], ln, len(last)))
        print('   file tail:', last[-90:].decode('utf-8', 'replace'))
        print('-' * 60)

scan('fotomentah_202606021037_simpkbbatuv2.sql', set(range(795, 802)))
scan('datapengujian_202606021037_simpkbbatuv2.sql', set(range(1059, 1068)))
scan('penguji_202606021037_simpkbbatuv2.sql', set())