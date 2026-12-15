import csv, os

csv.field_size_limit(10 ** 9)
SEP = r'D:\ESTRO HUTAMA\Project Estro\DISHUB & BPTD\DISHUB Kota Batu\Firmware SIM PKB\Database SIM PKB Batu\2026\DB Backup September 2026'
S = '_202609111017_simpkbbatuv2.csv'

TARGETS = {
    'DataArea': ['logo_gray'],
    'DataBrand': ['vehicle_brand_desc'],
    'DataFuel': ['fuel_desc'],
    'DataIssuance': ['issuance_desc'],
    'DataKlsJln': ['vehicle_width'],
    'DataSubVehicle': ['vehicle_sub_desc'],
    'DataUser': ['job_active'],
    'DataVarianType': ['vehicle_varian_type_desc'],
    'DataVehicleType': ['vehicle_type_desc'],
    'VarianData': ['vehicle_varian_desc'],
    'jeniskendaraan': ['keterangan'],
    'kodepenerbitan': ['keterangan'],
    'kodewilayah': ['nama'],
    'nomorkendalivalid': ['nomorkendali'],
    'direktur': ['flag_aktif'],
    'penguji': ['id_pegawai'],
    'pengujians': ['daya_rem_parkir_r', 'kemenhub_api_log'],
    'datapengujian_v1': ['area_from_id'],
    'datarfid': ['rfid_tid'],
    'datapengujian': ['jaraksumbu4_5'],
}

for t, cols in TARGETS.items():
    p = os.path.join(SEP, t + S)
    if not os.path.exists(p):
        print(t, ': FILE MISSING')
        continue
    try:
        with open(p, encoding='utf-8', newline='') as f:
            r = csv.reader(f, delimiter=';', quotechar='"')
            header = next(r)
            idxs = {}
            for c in cols:
                if c in header:
                    idxs[c] = header.index(c)
            samples = {i: [] for i in idxs.values()}
            maxlen = {i: 0 for i in idxs.values()}
            nrows = 0
            limit = 5000 if t in ('datapengujian', 'datarfid') else 100000
            for row in r:
                nrows += 1
                for i in idxs.values():
                    if i < len(row):
                        v = row[i]
                        if len(v) > maxlen[i]:
                            maxlen[i] = len(v)
                        if len(samples[i]) < 3 and v.strip():
                            samples[i].append(v[:60])
                if nrows >= limit:
                    break
        print('%s (scanned %d rows):' % (t, nrows))
        for c, i in idxs.items():
            print('   %s: maxLen=%d samples=%s' % (c, maxlen[i], samples[i]))
    except Exception as e:
        print(t, 'ERROR', str(e)[:120])