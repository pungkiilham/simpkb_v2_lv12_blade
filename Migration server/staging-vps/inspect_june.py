import os

JUN = r'D:\ESTRO HUTAMA\Project Estro\DISHUB & BPTD\DISHUB Kota Batu\Firmware SIM PKB\Database SIM PKB Batu\2026\DB Backup June 2026'

def peek(name, lineNos, ctx=160):
    path = os.path.join(JUN, name)
    size = os.path.getsize(path)
    print('=' * 20, name, f'({size} bytes)')
    with open(path, 'rb') as f:
        first = f.read(6)
        print('  first 6 bytes:', first)
        f.seek(0)
        ln = 0
        target = set(lineNos)
        maxlen = max(target)
        for raw in f:
            ln += 1
            if ln in target:
                head = raw[:ctx].decode('utf-8', 'replace')
                tail = raw[-80:].decode('utf-8', 'replace') if len(raw) > ctx else ''
                print(f'  line {ln} len={len(raw)}')
                print(f'    head: {head!r}')
                if tail:
                    print(f'    tail: {tail!r}')
            if ln > maxlen:
                break

peek('penguji_202606021037_simpkbbatuv2.sql', [1, 2, 3, 4])
peek('fotomentah_202606021037_simpkbbatuv2.sql', [791, 792, 793, 794])
peek('datapengujian_202606021037_simpkbbatuv2.sql', [1055, 1056, 1057, 1058])