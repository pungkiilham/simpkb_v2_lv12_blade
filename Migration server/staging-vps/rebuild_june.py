#!/usr/bin/env python3
"""Rebuild truncated Navicat SQL exports: keep only complete row-lines,
normalize statement terminators. Truncated rows are logged (by first field)."""
import re

def rebuild(src, dst, label):
    kept = 0
    skipped = []
    stmts = []
    cur_hdr = None
    cur_rows = []
    with open(src, 'rb') as f:
        for raw in f:
            line = raw.decode('utf-8', 'replace').rstrip('\r\n')
            s = line.strip()
            if s.startswith('INSERT INTO'):
                if cur_hdr is not None:
                    stmts.append((cur_hdr, cur_rows))
                cur_hdr = s
                cur_rows = []
            elif s.startswith("('"):
                if s.endswith('),') or s.endswith(');'):
                    cur_rows.append(s)
                    kept += 1
                else:
                    m = re.match(r"\(\s*'([^']*)'", s)
                    skipped.append(m.group(1) if m else s[:40] + '...')
            # other lines (blank/SET/comments) ignored
    if cur_hdr is not None:
        stmts.append((cur_hdr, cur_rows))
    nstmt = 0
    with open(dst, 'w', encoding='utf-8') as out:
        out.write('SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n')
        for hdr, rows in stmts:
            if not rows:
                continue
            nstmt += 1
            out.write(hdr + '\n')
            for i, r in enumerate(rows):
                r = r.rstrip()
                if r.endswith('),'):
                    r = r[:-1]
                elif r.endswith(');'):
                    r = r[:-1]
                out.write('\t' + r + (';\n' if i == len(rows) - 1 else ',\n'))
        out.write('SET FOREIGN_KEY_CHECKS=1;\n')
    print('%s: kept %d rows in %d statements | skipped %d truncated rows: %s'
          % (label, kept, nstmt, len(skipped), skipped[:10]))

rebuild('/root/migration/fotomentah_june2026.sql', '/root/migration/fotomentah_june_fixed.sql', 'fotomentah')
rebuild('/root/migration/datapengujian_june2026.sql', '/root/migration/datapengujian_june_fixed.sql', 'datapengujian')
rebuild('/root/migration/penguji_june2026.sql', '/root/migration/penguji_june_fixed.sql', 'penguji')
print('REBUILD_DONE')