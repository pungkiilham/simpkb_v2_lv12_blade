#!/usr/bin/env python3
"""
Navicat CSV -> MySQL SQL converter for SIM PKB Kota Batu backups. (v2)

Handles Navicat's CSV export format:
  - delimiter: ';'
  - quoting: '"' with "" escape inside quoted fields
  - NULL  = UNQUOTED empty field
  - ''    = quoted empty field ("")
  - embedded newlines inside quoted fields (capped multi-line accumulation)
  - streaming (low memory), batched INSERT statements
  - utf-8 with latin-1 fallback per file
  - corrupt/binary rows quarantined to <table>.bad.txt instead of crashing

Usage: python3 csv2sql.py <src_csv_dir> <out_sql_dir> [suffix]
  suffix: filename pattern to strip, default '_202609111017_simpkbbatuv2.csv'
"""
import os
import sys
import glob
import time

SKIP_TABLES = {
    'cache', 'cache_locks', 'sessions',
    'jobs', 'job_batches', 'failed_jobs',
    'migrations',  # schema comes from `php artisan migrate`
}
# Blob columns whose content was destroyed by Navicat's CSV export
# (binary bytes mangled into U+FFFD replacement chars). Set to NULL on import;
# intact raw photos for <= Jun 2026 come from fotomentah_june2026.sql instead.
NULL_BLOB_COLS = {
    'datarfid': {'fotodepansmall', 'fotobelakangsmall', 'fotokanansmall', 'fotokirismall'},
    'datapengujian': {'fotodepansmall', 'fotobelakangsmall', 'fotokanansmall', 'fotokirismall'},
    'datapengujian_v1': {'fotodepansmall', 'fotobelakangsmall', 'fotokanansmall', 'fotokirismall'},
}
# MySQL JSON columns reject empty strings ('' -> ERROR 3140). Map empty-string
# values in these columns to SQL NULL instead.
JSON_COLS = {
    'pengujians': {'persetujuan_penguji', 'kemenhub_lastexam_result'},
}
BATCH = 400
CHUNK = 1 << 20          # 1MB read chunks
MAX_MULTILINE = 20       # max physical lines a single record may span
MAX_PENDING = 1 << 20    # max bytes a single pending record may hold
MAX_BAD_LOG = 200


def sql_escape(s: str) -> str:
    out = []
    for ch in s:
        if ch == '\\':
            out.append('\\\\')
        elif ch == "'":
            out.append("\\'")
        elif ch == '\n':
            out.append('\\n')
        elif ch == '\r':
            out.append('\\r')
        elif ch == '\x1a':
            out.append('\\z')
        else:
            out.append(ch)
    return ''.join(out)


def parse_record(line: str):
    """Parse one CSV record. Returns list of (value, is_quoted, is_null)
    or None if the record ends inside an open quote (continues next line)."""
    fields = []
    cur = []
    in_q = False
    saw_quote = False
    i = 0
    n = len(line)
    while i < n:
        c = line[i]
        if in_q:
            if c == '"':
                if i + 1 < n and line[i + 1] == '"':
                    cur.append('"')
                    i += 2
                    continue
                in_q = False
                i += 1
                continue
            cur.append(c)
            i += 1
            continue
        if c == '"':
            in_q = True
            saw_quote = True
            i += 1
            continue
        if c == ';':
            val = ''.join(cur)
            fields.append((val, saw_quote, (not saw_quote) and val == ''))
            cur = []
            saw_quote = False
            i += 1
            continue
        if c == '\r':
            i += 1
            continue
        cur.append(c)
        i += 1
    if in_q:
        return None
    val = ''.join(cur)
    fields.append((val, saw_quote, (not saw_quote) and val == ''))
    return fields


def field_to_sql(value, is_quoted, is_null) -> str:
    if is_null:
        return 'NULL'
    return "'" + sql_escape(value) + "'"


def convert_file(csv_path: str, out_path: str, table: str):
    t0 = time.time()
    rows_out = 0
    bad_count = 0
    header = None
    bad_log = []
    used_enc = 'utf-8'

    for enc in ('utf-8', 'latin-1'):
        try:
            f = open(csv_path, 'r', encoding=enc, newline='')
        except OSError:
            raise
        out = open(out_path, 'w', encoding='utf-8', newline='\n')
        badf = open(out_path + '.bad.txt', 'w', encoding='utf-8', errors='replace')
        out.write(
            f"-- {table}: converted from {os.path.basename(csv_path)} (encoding={enc})\n"
            "SET NAMES utf8mb4;\n"
            "SET FOREIGN_KEY_CHECKS=0;\n"
            "SET sql_mode='';\n"
            f"TRUNCATE TABLE `{table}`;\n"
        )
        state = {'rows': 0}

        def log_bad(reason, snippet):
            nonlocal bad_count
            bad_count += 1
            if len(bad_log) < MAX_BAD_LOG:
                bad_log.append(f'{reason}: {snippet[:300]!r}')

        values_buf = []
        blob_idx = set()
        json_idx = set()
        blob_cols = NULL_BLOB_COLS.get(table, set())
        json_cols = JSON_COLS.get(table, set())

        def flush_values():
            if values_buf:
                out.write('INSERT INTO `%s` (%s) VALUES\n' % (
                    table, ','.join('`%s`' % c for c in header)))
                out.write(',\n'.join(values_buf))
                out.write(';\n')
                values_buf.clear()

        def handle_record(rec, line):
            nonlocal header, blob_idx, json_idx
            if header is None:
                header = [v for (v, _, _) in rec]
                blob_idx = {i for i, c in enumerate(header) if c in blob_cols}
                json_idx = {i for i, c in enumerate(header) if c in json_cols}
                return
            if len(rec) != len(header):
                log_bad('colcount %d vs %d' % (len(rec), len(header)), line)
                return
            vals = []
            for i, r in enumerate(rec):
                if i in blob_idx:
                    vals.append('NULL')
                elif i in json_idx and (not r[2]) and r[0] == '':
                    vals.append('NULL')  # JSON column: empty string -> NULL
                else:
                    vals.append(field_to_sql(*r))
            values_buf.append('(' + ', '.join(vals) + ')')
            state['rows'] += 1
            if len(values_buf) >= BATCH:
                flush_values()

        pending = ''
        pending_lines = 0
        eof = False
        while not eof:
            chunk = f.read(CHUNK)
            if not chunk:
                eof = True
            parts = chunk.split('\n') if chunk else []
            # If the chunk ends mid-line, the last part is a partial tail.
            # Process the COMPLETE parts first, then hold the tail until the
            # next chunk (at EOF it stays in parts and gets force-parsed).
            holds_tail = bool(chunk) and not chunk.endswith('\n') and not eof
            tail = None
            if holds_tail:
                tail = parts.pop()
            for part in parts:
                if not part and not pending:
                    continue  # skip blank lines
                line = (pending + '\n' + part) if pending else part
                rec = parse_record(line)
                if rec is None:
                    pending = line
                    pending_lines += 1
                    if pending_lines > MAX_MULTILINE or len(pending) > MAX_PENDING:
                        log_bad('unterminated quote / binary blob', line)
                        pending = ''
                        pending_lines = 0
                    continue
                pending = ''
                pending_lines = 0
                handle_record(rec, line)
            if tail is not None:
                pending = (pending + '\n' + tail) if pending else tail
                pending_lines += 1
            if eof and pending:
                log_bad('EOF inside open record', pending)
                pending = ''

        flush_values()
        out.write('SET FOREIGN_KEY_CHECKS=1;\n')
        out.close()
        badf.write('\n'.join(bad_log))
        badf.close()
        f.close()
        used_enc = enc
        break  # success
        # (UnicodeDecodeError caught below triggers latin-1 retry)

    dt = time.time() - t0
    size_mb = os.path.getsize(out_path) / 1e6 if os.path.exists(out_path) else 0
    flag = ' [latin-1 fallback!]' if used_enc == 'latin-1' else ''
    print(f'  {table}: {state["rows"]} rows, {bad_count} bad, {size_mb:.1f} MB sql, {dt:.1f}s{flag}')
    for s in bad_log[:3]:
        print(f'    BAD: {s[:160]}', file=sys.stderr)
    return state['rows'], bad_count


def main():
    src = sys.argv[1]
    outdir = sys.argv[2]
    suffix = sys.argv[3] if len(sys.argv) > 3 else '_202609111017_simpkbbatuv2.csv'
    os.makedirs(outdir, exist_ok=True)
    files = sorted(glob.glob(os.path.join(src, '*' + suffix)))
    if not files:
        print('No CSV files found in', src)
        sys.exit(1)
    total_rows = 0
    total_bad = 0
    manifest = []
    print(f'Converting {len(files)} CSV files...')
    for path in files:
        base = os.path.basename(path)
        table = base[: -len(suffix)]
        if table in SKIP_TABLES:
            print(f'  {table}: SKIPPED')
            manifest.append((table, 'SKIPPED', 0))
            continue
        out_path = os.path.join(outdir, table + '.sql')
        try:
            rows, bad = convert_file(path, out_path, table)
            total_rows += rows
            total_bad += bad
            manifest.append((table, 'OK', rows))
        except UnicodeDecodeError as e:
            print(f'  {table}: decode failed even with latin-1 - {e}', file=sys.stderr)
            manifest.append((table, f'FAILED: {e}', 0))
        except Exception as e:
            print(f'  {table}: FAILED - {e}', file=sys.stderr)
            manifest.append((table, f'FAILED: {e}', 0))
    with open(os.path.join(outdir, '_manifest.txt'), 'w', encoding='utf-8') as m:
        for t, status, rows in manifest:
            m.write(f'{t}\t{status}\t{rows}\n')
    print(f'DONE: {total_rows} rows total, {total_bad} bad rows, manifest in {outdir}')


if __name__ == '__main__':
    main()