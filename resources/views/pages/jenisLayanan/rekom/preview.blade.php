@php
    $kendaraan = $pengujian->kendaraan;
    $pendaftaran = $pengujian->pendaftaran;
    $lastExam = data_get($pengujian->kemenhub_lastexam_result, 'lastexam.data', []);
    $tujuan = $pendaftaran?->dataArea;
    // updated_at disimpan saat proses rekomendasi berhasil, sehingga tanggal surat
    // selalu mengikuti waktu proses, bukan waktu halaman dicetak/dibuka.
    $tanggalProses = $pengujian->updated_at ?? $pengujian->created_at;
    $formatDate = static function ($date) {
        if (empty($date)) return '-';
        try { return \Carbon\Carbon::parse($date)->translatedFormat('d F Y'); } catch (\Throwable $e) { return '-'; }
    };
    $alamat = collect([$kendaraan?->alamat_pemilik, $kendaraan?->rt ? 'RT ' . $kendaraan->rt : null, $kendaraan?->rw ? 'RW ' . $kendaraan->rw : null, $kendaraan?->kelurahan, $kendaraan?->kecamatan, $kendaraan?->kabupaten])->filter()->implode(', ');
    $tujuanNama = $tujuan?->area_name ?: $kendaraan?->area?->area_name ?: '-';
    $jenisKendaraan = $pendaftaran?->jenisKendaraan?->name ?: $kendaraan?->jenisKendaraan?->name ?: $kendaraan?->keterangan_jenis_kendaraan ?: '-';
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Preview Rekomendasi Numpang Uji</title>
  <style>
    :root { --ink:#3e484c; }
    * { box-sizing:border-box; }
    body { margin:0; background:#e9ecef; font-family:Arial, Helvetica, sans-serif; color:var(--ink); }
    .toolbar { position:sticky; top:0; z-index:10; display:flex; justify-content:space-between; align-items:center; gap:12px; padding:12px 18px; background:#172554; color:#fff; }
    .toolbar a, .toolbar button { border:0; border-radius:6px; padding:9px 14px; font:600 14px Arial, sans-serif; cursor:pointer; text-decoration:none; }
    .toolbar a { background:#e2e8f0; color:#172554; }
    .toolbar button { background:#16a34a; color:#fff; }
    .sheet { position:relative; width:210mm; min-height:297mm; margin:12mm auto; padding:10.7mm 17.5mm 17mm; overflow:hidden; background:#fff; font-size:10.1pt; line-height:1.15; }
    .letterhead { height:38mm; display:grid; grid-template-columns:25mm 1fr 26mm; align-items:start; text-align:center; }
    .crest { width:20mm; height:24mm; justify-self:start; margin:1mm 0 0 4mm; object-fit:contain; }
    .dept-logo { width:23mm; height:25mm; justify-self:end; margin:1mm 2mm 0 0; object-fit:contain; }
    .head-text { padding-top:1mm; color:#404b50; font-weight:800; letter-spacing:1.1px; }
    .head-text .gov { font-size:16.6pt; }.head-text .dept { font-size:16.4pt; line-height:.98; }.head-text .upt { font-size:12.5pt; letter-spacing:.4px; margin-top:1.5mm; }
    .head-text address { font-size:9.4pt; font-weight:500; font-style:italic; letter-spacing:.3px; margin-top:1mm; }
    .meta-row { display:grid; grid-template-columns:1fr 62mm; gap:11mm; margin-top:2.1mm; font-weight:700; }.meta table { border-collapse:collapse; }.meta td { padding:1px 0; }.meta td:first-child { width:18mm; }.meta td:nth-child(2) { width:4mm; }.recipient div { min-height:3.6mm; }
    .watermark { position:absolute; z-index:0; width:112mm; height:112mm; left:49mm; top:96mm; object-fit:contain; opacity:.10; }.body { position:relative; z-index:1; margin-top:8.5mm; }p { margin:0; }.intro { margin-bottom:1mm; }
    .vehicle, .list { width:100%; border-collapse:collapse; }.vehicle td, .list td { padding:1px 0; vertical-align:top; }.vehicle td:nth-child(1), .list td:nth-child(1) { width:7mm; }.vehicle td:nth-child(2) { width:41mm; }.vehicle td:nth-child(3), .list td:nth-child(3) { width:4mm; }.vehicle td:nth-child(4), .vehicle td:nth-child(5), .vehicle td:nth-child(6), .list td:last-child { font-weight:700; }.vehicle td:nth-child(5) { width:4mm; text-align:center; }.vehicle td:nth-child(6) { width:31mm; }.list { width:auto; }.list td:nth-child(2) { width:45mm; }
    .section { margin-top:6mm; }.section strong, .recommendation strong { display:block; margin-bottom:1mm; }.recommendation { margin-top:6mm; }.closing { margin-top:12.5mm; }.signature { width:67mm; margin:25.5mm 0 0 auto; text-align:center; font-size:9.7pt; font-weight:700; }.signature .date { display:flex; justify-content:space-between; padding:0 5mm 0 6mm; font-weight:500; margin-bottom:6.5mm; }.signature .role { line-height:1.05; }.signature .name { margin-top:22mm; text-decoration:underline; }.signature .nip { margin-top:1px; }
    @media print { body { background:#fff; }.toolbar { display:none; }.sheet { min-height:0; height:auto; margin:0; box-shadow:none; break-after:avoid-page; page-break-after:avoid; } } @page { size:A4; margin:0; }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="{{ route('listrekom') }}">← Kembali ke daftar</a>
    <span>Preview surat rekomendasi</span>
    <button type="button" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
  </div>
  <main class="sheet">
    <header class="letterhead">
      <img class="crest" src="{{ asset('assets/Logo_Kota_Batu.png') }}" alt="Lambang Kota Batu">
      <div class="head-text"><div class="gov">PEMERINTAH KOTA BATU</div><div class="dept">DINAS PERHUBUNGAN</div><div class="upt">UPT PENGUJIAN KENDARAAN BERMOTOR</div><address>Jl. Raya Tlekung No.212, Desa Tlekung, Kec. Junrejo</address></div>
      <img class="dept-logo" src="{{ asset('assets/logodishub.png') }}" alt="Logo Dinas Perhubungan">
    </header>
    <div class="meta-row"><table class="meta"><tr><td>NOMOR</td><td>:</td><td>551.25/-/NPU-02/{{ optional($pengujian->created_at)->format('Y') }}</td></tr><tr><td>SIFAT</td><td>:</td><td>-</td></tr><tr><td>LAMPIRAN</td><td>:</td><td>-</td></tr><tr><td>PERIHAL</td><td>:</td><td>REKOM NUMPANG UJI</td></tr></table><div class="recipient">Kepada<div>Yth. KEPALA DINAS PERHUBUNGAN</div><div>di_</div><div>{{ strtoupper($tujuanNama) }}</div></div></div>
    <img class="watermark" src="{{ asset('assets/logodishub.png') }}" alt="" aria-hidden="true">
    <section class="body">
      <p class="intro">Dengan ini disampaikan persetujuan untuk pengujian kendaraan:</p>
      <table class="vehicle"><tbody>
        <tr><td>1)</td><td>No. Uji / No. Kendaraan</td><td>:</td><td>{{ $kendaraan?->nomor_uji ?? '-' }}</td><td>/</td><td>{{ $kendaraan?->nomor_kendaraan ?? '-' }}</td></tr>
        <tr><td>2)</td><td>Nama Pemilik</td><td>:</td><td colspan="3">{{ $kendaraan?->nama_pemilik ?? '-' }}</td></tr>
        <tr><td>3)</td><td>Alamat Pemilik</td><td>:</td><td colspan="3">{{ $alamat ?: '-' }}</td></tr>
        <tr><td>4)</td><td>Jenis Kendaraan</td><td>:</td><td>{{ $jenisKendaraan }}</td><td>/</td><td>{{ $kendaraan?->keterangan_jenis_kendaraan ?? '-' }}</td></tr>
        <tr><td>5)</td><td>No. Rangka / No. Mesin</td><td>:</td><td>{{ $kendaraan?->nomor_rangka ?? '-' }}</td><td>/</td><td>{{ $kendaraan?->nomor_mesin ?? '-' }}</td></tr>
        <tr><td>6)</td><td>Merk/Tipe</td><td>:</td><td>{{ $kendaraan?->merk ?? '-' }}</td><td>/</td><td>{{ $kendaraan?->tipe ?? '-' }}</td></tr>
        <tr><td>7)</td><td>Bahan Bakar / Tahun Buat</td><td>:</td><td>{{ $kendaraan?->fuel?->fuel_name ?? data_get($lastExam, 'fuel', '-') ?: '-' }}</td><td>/</td><td>{{ $kendaraan?->tahun ?? data_get($lastExam, 'thpembuatan', '-') }}</td></tr>
      </tbody></table>
      <div class="section"><strong>Kendaraan tersebut diatas terakhir diuji berkala:</strong><table class="list"><tr><td>a)</td><td>Tempat</td><td>:</td><td>{{ data_get($lastExam, 'areaname', '-') }}</td></tr><tr><td>b)</td><td>Masa Berlaku Uji</td><td>:</td><td>{{ $formatDate(data_get($lastExam, 'masaberlakuuji')) }}</td></tr><tr><td></td><td>Nama</td><td>:</td><td>-</td></tr><tr><td></td><td>NRP</td><td>:</td><td>-</td></tr></table></div>
      <div class="recommendation"><strong>Sesuai dengan permohonan pemilik, kendaraan tersebut sudah memenuhi syarat untuk:</strong><table class="list"><tr><td>a)</td><td>Rekomendasi ke</td><td>:</td><td>{{ strtoupper($tujuanNama) }}</td></tr><tr><td>b)</td><td>Masa Berlaku Rekomendasi</td><td>:</td><td>{{ $formatDate($pendaftaran?->tanggal_mati_uji) }}</td></tr><tr><td></td><td>Alasan Rekomendasi</td><td>:</td><td>{{ $pendaftaran?->jenisPengujian?->name ?? '-' }}</td></tr></table></div>
      <p class="closing">Demikian disampaikan kepada saudara, untuk mendapatkan penyelesaian lebih lanjut.</p>
      <div class="signature"><div class="date"><span>Batu,</span><span>{{ $tanggalProses ? $tanggalProses->format('d F Y') : '-' }}</span></div><div class="role">An. KEPALA DINAS PERHUBUNGAN<br>KEPALA UPT PENGUJIAN KENDARAAN<br>BERMOTOR KOTA BATU</div><div class="name">ZAMZAM RAHMAWAN LUHFANI, SE</div><div class="nip">NIP. 19690518 200701 1 012</div></div>
    </section>
  </main>
</body>
</html>
