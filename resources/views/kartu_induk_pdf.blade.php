<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kartu Induk - {{ $kendaraan->nomor_uji ?? '' }}</title>
<style>
@page { size: 330mm 210mm landscape; margin: 3mm 4mm 3mm 4mm; }
* { box-sizing: border-box; }
body { font-family: Arial, sans-serif; font-size: 5pt; color: #000; margin: 0; padding: 0; line-height: 1.25; }
table { border-collapse: collapse; width: 100%; }
td { border: 0.3pt solid #000; padding: 0.25mm 0.7mm; vertical-align: top; font-size: 4.5pt; }
.sh { background-color: #c0c0c0; font-weight: bold; text-align: center; font-size: 4.5pt; padding: 0.4mm; border: 0.3pt solid #000; }
.num { text-align: right; white-space: nowrap; padding-right: 0.5mm; width: 4mm; }
.lbl { white-space: nowrap; }
.colon { text-align: center; width: 2mm; padding: 0.25mm 0.3mm; }
.photo-placeholder { border: 0.3pt dashed #aaa; display: inline-block; font-size: 3.5pt; color: #aaa; text-align: center; line-height: 1.2; }
</style>
</head>
<body>
{{-- Shorthand relasi --}}
@php
    $sp = $kendaraan->spesifikasiKendaraan;
    $sr = $kendaraan->sertifikasiKendaraan;
    $su = $kendaraan->uraianSumbuKendaraan;
    $beratKosong = ($su->berat_sumbu_1 ?? 0) + ($su->berat_sumbu_2 ?? 0)
                 + ($su->berat_sumbu_3 ?? 0) + ($su->berat_sumbu_4 ?? 0)
                 + ($su->berat_sumbu_5 ?? 0);
    $fD = function($v) {
        if (empty($v) || $v === '0000-00-00') return '-';
        try { return \Carbon\Carbon::parse($v)->format('d-m-Y'); } catch(\Exception $e){ return '-'; }
    };
@endphp

{{-- HEADER --}}
<table style="margin-bottom:0.3mm; border:none;">
  <tr>
    <td style="border:none; font-size:3.8pt; font-style:italic; width:70%; padding:0 0 0.2mm 0;">DASAR : PERATURAN MENTERI PERHUBUNGAN REPUBLIK INDONESIA NOMOR PM. 19 TAHUN 2021 TENTANG PENGUJIAN BERKALA KENDARAAN BERMOTOR</td>
    <td style="border:none; font-size:5pt; font-weight:bold; width:30%; text-align:right; padding:0;">WARNA : MERAH MUDA</td>
  </tr>
</table>
<div style="text-align:center; font-size:7pt; font-weight:bold; letter-spacing:0.5px; margin-bottom:0.3mm;">KARTU INDUK UJI BERKALA {{ strtoupper($kendaraan->keterangan_jenis_kendaraan ?? 'KENDARAAN BERMOTOR') }}</div>
<div style="text-align:right; font-size:4.5pt; font-weight:bold; margin-bottom:0.3mm;">No. Uji Berkala &nbsp;:&nbsp; {{ $kendaraan->nomor_uji ?? '-' }}</div>

{{-- MAIN 3-COLUMN TABLE --}}
<table style="border:0.5pt solid #000;">
<tr>

{{-- ========== LEFT: Uraian + Berat ========== --}}
<td style="width:53%; border-right:0.5pt solid #000; padding:0; vertical-align:top;">
  <table>
    <tr><td colspan="6" class="sh">URAIAN TENTANG KENDARAAN</td></tr>
    <tr><td class="num">1.</td><td class="lbl">Merek Pabrik</td><td class="colon">:</td><td colspan="3">{{ $kendaraan->merk ?? '-' }}</td></tr>
    <tr><td class="num">2.</td><td class="lbl">Tipe</td><td class="colon">:</td><td colspan="3">{{ $kendaraan->tipe ?? '-' }}</td></tr>
    <tr><td class="num">3.</td><td class="lbl">Jenis</td><td class="colon">:</td><td colspan="3">{{ $kendaraan->keterangan_jenis_kendaraan ?? '-' }}</td></tr>
    <tr><td class="num">4.</td><td class="lbl">Tahun Pembuatan/Perakitan</td><td class="colon">:</td><td colspan="3">{{ $kendaraan->tahun ?? '-' }}</td></tr>
    <tr><td class="num">5.</td><td class="lbl">Tgl Uji Berkala Pendaftaran</td><td class="colon">:</td><td colspan="3">{{ $fD($kendaraan->tanggal_uji) }}</td></tr>
    <tr><td class="num">6.</td><td class="lbl">Tgl Uji Berkala Pertama</td><td class="colon">:</td><td colspan="3">{{ $fD($kendaraan->tanggal_uji) }}</td></tr>
    <tr><td class="num">7.</td><td class="lbl">Nomor Landasan / Rangka</td><td class="colon">:</td><td colspan="3">{{ $kendaraan->nomor_rangka ?? '-' }}</td></tr>
    <tr><td class="num">8.</td><td class="lbl">Nomor Mesin</td><td class="colon">:</td><td colspan="3">{{ $kendaraan->nomor_mesin ?? '-' }}</td></tr>
    <tr>
      <td class="num">9.</td><td class="lbl">Jarak Sumbu Roda</td><td class="colon">:</td>
      <td colspan="3" style="font-size:4pt;">
        1-2: {{ $su->konfigurasi_sumbu_1 ?? '-' }} mm
        @if(!empty($su->konfigurasi_sumbu_2)) &nbsp; 2-3: {{ $su->konfigurasi_sumbu_2 }} mm @endif
        @if(!empty($su->konfigurasi_sumbu_3)) &nbsp; 3-4: {{ $su->konfigurasi_sumbu_3 }} mm @endif
      </td>
    </tr>
    <tr>
      <td class="num">10.</td><td class="lbl">Panjang Total</td><td class="colon">:</td>
      <td>{{ $sp->dimensi_panjang ?? '-' }} mm</td>
      <td style="font-size:4pt; white-space:nowrap;">p: {{ $sp->bak_panjang ?? '-' }} mm</td>
      <td style="font-size:4pt; white-space:nowrap;">r: {{ $sp->bak_tinggi ?? '-' }} mm</td>
    </tr>
    <tr>
      <td class="num">11.</td><td class="lbl">Lebar Total</td><td class="colon">:</td>
      <td>{{ $sp->dimensi_lebar ?? '-' }} mm</td>
      <td style="font-size:4pt; white-space:nowrap;">q: {{ $sp->bak_lebar ?? '-' }} mm</td>
      <td></td>
    </tr>
    <tr><td class="num">12.</td><td class="lbl">Tinggi Total</td><td class="colon">:</td><td>{{ $sp->dimensi_tinggi ?? '-' }} mm</td><td colspan="2"></td></tr>

    <tr><td colspan="6" class="sh" style="text-align:left; padding-left:1mm;">BERAT, DAYA ANGKUT, KELAS JALAN YANG PALING RENDAH, UKURAN BAN YANG DIIZINKAN</td></tr>
    <tr><td class="num">a.</td><td class="lbl">Jumlah berat yang diperbolehkan</td><td class="colon">:</td><td>{{ $sp->jbb ?? '-' }}</td><td colspan="2">(kg)</td></tr>
    <tr><td class="num">b.</td><td class="lbl">Jml berat kombinasi diperbolehkan</td><td class="colon">:</td><td>{{ $sp->jumlah_berat_kombinasi_diizinkan ?? '-' }}</td><td colspan="2">(kg)</td></tr>

    @foreach([
      ['c','Berat kendaraan sumbu ke-1', $su->berat_sumbu_1 ?? '-'],
      ['d','Berat kendaraan sumbu ke-2', $su->berat_sumbu_2 ?? '-'],
      ['e','Berat kendaraan sumbu ke-3', $su->berat_sumbu_3 ?? '-'],
      ['f','Berat kendaraan sumbu ke-4', $su->berat_sumbu_4 ?? '-'],
      ['g','Berat kendaraan sumbu ke-5', $su->berat_sumbu_5 ?? '-'],
    ] as [$n, $l, $v])
    <tr><td class="num">{{ $n }}.</td><td class="lbl">{{ $l }}</td><td class="colon">:</td><td>{{ $v }}</td><td colspan="2">(kg)</td></tr>
    @endforeach

    <tr><td class="num">h.</td><td class="lbl">Jumlah (Berat kosong)</td><td class="colon">:</td><td>{{ $beratKosong ?: '-' }}</td><td colspan="2">(kg)</td></tr>
    <tr><td class="num">i.</td><td class="lbl">Daya angkut orang</td><td class="colon">:</td><td colspan="3">{{ $sp->tempat_duduk ?? '-' }} orang = {{ ($sp->tempat_duduk ?? 0) * 60 }} kg</td></tr>
    <tr><td class="num">j.</td><td class="lbl">Daya angkut barang</td><td class="colon">:</td><td>{{ $sp->daya_angkut_barang ?? '-' }}</td><td colspan="2">(kg)</td></tr>
    <tr><td class="num">k.</td><td class="lbl">Jumlah berat yang diizinkan</td><td class="colon">:</td><td>{{ $sp->jumlah_berat_diizinkan ?? '-' }}</td><td colspan="2">(kg)</td></tr>
    <tr><td class="num">l.</td><td class="lbl">Jml berat kombinasi diizinkan</td><td class="colon">:</td><td>{{ $sp->jumlah_berat_kombinasi_diizinkan ?? '-' }}</td><td colspan="2">(kg)</td></tr>
    <tr><td class="num">m.</td><td class="lbl">Muatan sumbu yang paling berat</td><td class="colon">:</td><td>{{ $sp->muatan_sumbu_terberat ?? '-' }}</td><td colspan="2">(kg)</td></tr>
    <tr><td class="num">n.</td><td class="lbl">Kelas jalan yang terendah</td><td class="colon">:</td><td colspan="3">{{ $sp->kelas_jalan ?? '-' }}</td></tr>

    @foreach([
      ['o','Pemakaian ban diizinkan sumbu 1', $su->pemakaian_sumbu_1 ?? '-'],
      ['p','Pemakaian ban diizinkan sumbu 2', $su->pemakaian_sumbu_2 ?? '-'],
      ['q','Pemakaian ban diizinkan sumbu 3', $su->pemakaian_sumbu_3 ?? '-'],
      ['r','Pemakaian ban diizinkan sumbu 4', $su->pemakaian_sumbu_4 ?? '-'],
      ['s','Pemakaian ban diizinkan sumbu 5', $su->pemakaian_sumbu_5 ?? '-'],
    ] as [$n, $l, $v])
    <tr><td class="num">{{ $n }}.</td><td class="lbl">{{ $l }}</td><td class="colon">:</td><td colspan="3">{{ $v }}</td></tr>
    @endforeach

    <tr><td class="num">t.</td><td class="lbl">Konfigurasi sumbu roda</td><td class="colon">:</td><td colspan="3">{{ $su->konfigurasi_sumbu ?? '-' }}</td></tr>
  </table>
</td>

{{-- ========== MIDDLE: Keistimewaan + Sertifikat ========== --}}
<td style="width:26%; border-right:0.5pt solid #000; padding:0; vertical-align:top;">
  <table>
    <tr><td colspan="3" class="sh">KEISTIMEWAAN</td></tr>
    <tr><td colspan="3" style="font-size:4.5pt; font-weight:bold; padding:0.3mm 0.7mm;">13. Rumah-rumah (karoseri)</td></tr>
    @foreach([
      ['a','Jenis', $sp->jenis_karoseri ?? '-'],
      ['b','Bahan', $sp->bahan_utama ?? '-'],
      ['c','Banyak tempat duduk', $sp->tempat_duduk ?? '-'],
      ['d','TP', ''],
      ['e','STP', ''],
      ['f','Keterangan lain', ''],
    ] as [$n, $l, $v])
    <tr><td class="num" style="width:4mm;">{{ $n }}.</td><td class="lbl" style="font-size:4.5pt;">{{ $l }}</td><td style="font-size:4.5pt;">{{ $v }}</td></tr>
    @endforeach
    <tr><td colspan="3" style="font-size:4pt; padding:0.2mm 0.7mm;">Ukuran tempat keluar darurat : Panjang:___mm Lebar:___mm</td></tr>
    <tr><td colspan="3" style="font-size:4pt; padding:0.2mm 0.7mm;">Lebar pintu:___mm &nbsp; Tinggi ruang pnp:___mm</td></tr>
    <tr><td colspan="3" style="font-size:4pt; padding:0.2mm 0.7mm;">Jarak antar tempat duduk:___mm &nbsp; Lebar tempat duduk:___mm</td></tr>

    <tr><td colspan="3" class="sh" style="font-size:4.5pt;">SERTIFIKAT REGISTRASI UJI TIPE</td></tr>
    @foreach([
      ['Nama APM',                  $kendaraan->nama_importir ?? '-'],
      ['No. SRUT',                  $sr->sertifikat_registrasi_nomor ?? '-'],
      ['Tanggal SRUT',              $fD($sr->sertifikat_registrasi_tanggal ?? null)],
      ['No. SUT/SK Rancang Bangun', $sr->sertifikat_rancang_nomor ?? '-'],
      ['Tanggal SUT',               $fD($sr->sertifikat_rancang_tanggal ?? null)],
      ['Diterbitkan Oleh',          $sr->sertifikat_registrasi_penerbit ?? '-'],
      ['APM atau Karoseri',         $sp->nama_karoseri ?? '-'],
      ['R.O.H',                     ($sp->roh ?? '-') . ' mm'],
      ['F.O.H',                     ($sp->foh ?? '-') . ' mm'],
      ['Sudut Pergi',               '-'],
      ['Jarak Terendah',            ($sp->jarak_terendah ?? '-') . ' mm'],
      ['Isi Silinder',              ($sp->kubikasi_mesin ?? '-') . ' CC'],
      ['Daya motor penggerak',      ($sp->daya_mesin ?? '-') . ' KW'],
      ['Warna',                     $sp->warna_kabin ?? '-'],
      ['Kekuatan Sumbu 1',          $su->daya_sumbu_1 ?? '-'],
      ['Kekuatan Sumbu 2',          $su->daya_sumbu_2 ?? '-'],
      ['Kekuatan Sumbu 3',          $su->daya_sumbu_3 ?? '-'],
      ['Kekuatan Sumbu 4',          $su->daya_sumbu_4 ?? '-'],
      ['Kekuatan Sumbu 5',          $su->daya_sumbu_5 ?? '-'],
      ['Tgl Pembuatan Kartu Induk', \Carbon\Carbon::now()->format('d-m-Y')],
    ] as [$l, $v])
    <tr><td colspan="2" style="font-size:4pt; padding:0.2mm 0.5mm; white-space:nowrap;">{{ $l }}</td><td style="font-size:4pt; padding:0.2mm 0.5mm;">{{ $v }}</td></tr>
    @endforeach
  </table>
</td>

{{-- ========== RIGHT: Foto + TTD ========== --}}
<td style="width:21%; padding:0; vertical-align:top;">
  <table>
    <tr><td colspan="2" class="sh">FOTO</td></tr>

    <tr>
      <td style="width:50%; border:0.3pt solid #000; text-align:center; padding:0.5mm;">
        @if(!empty($fotoBase64['foto_depan']))
          <img src="{{ $fotoBase64['foto_depan'] }}" style="width:31mm; height:24mm; display:block; margin:auto; object-fit:cover;">
        @else
          <div class="photo-placeholder" style="width:31mm; height:24mm; padding-top:9mm;">Tampak<br>Depan</div>
        @endif
      </td>
      <td style="width:50%; border:0.3pt solid #000; text-align:center; padding:0.5mm;">
        @if(!empty($fotoBase64['foto_belakang']))
          <img src="{{ $fotoBase64['foto_belakang'] }}" style="width:31mm; height:24mm; display:block; margin:auto; object-fit:cover;">
        @else
          <div class="photo-placeholder" style="width:31mm; height:24mm; padding-top:9mm;">Tampak<br>Belakang</div>
        @endif
      </td>
    </tr>
    <tr>
      <td style="text-align:center; font-size:3.5pt; border:0.3pt solid #000; padding:0.2mm;">Tampak Depan</td>
      <td style="text-align:center; font-size:3.5pt; border:0.3pt solid #000; padding:0.2mm;">Tampak Belakang</td>
    </tr>
    <tr>
      <td style="border:0.3pt solid #000; text-align:center; padding:0.5mm;">
        @if(!empty($fotoBase64['foto_kanan']))
          <img src="{{ $fotoBase64['foto_kanan'] }}" style="width:31mm; height:24mm; display:block; margin:auto; object-fit:cover;">
        @else
          <div class="photo-placeholder" style="width:31mm; height:24mm; padding-top:9mm;">Tampak<br>Samping Kanan</div>
        @endif
      </td>
      <td style="border:0.3pt solid #000; text-align:center; padding:0.5mm;">
        @if(!empty($fotoBase64['foto_kiri']))
          <img src="{{ $fotoBase64['foto_kiri'] }}" style="width:31mm; height:24mm; display:block; margin:auto; object-fit:cover;">
        @else
          <div class="photo-placeholder" style="width:31mm; height:24mm; padding-top:9mm;">Tampak<br>Samping Kiri</div>
        @endif
      </td>
    </tr>
    <tr>
      <td style="text-align:center; font-size:3.5pt; border:0.3pt solid #000; padding:0.2mm;">Tampak Samping Kanan</td>
      <td style="text-align:center; font-size:3.5pt; border:0.3pt solid #000; padding:0.2mm;">Tampak Samping Kiri</td>
    </tr>

    <tr>
      <td style="border:0.3pt solid #000; font-size:4pt; font-weight:bold; padding:0.5mm;">Dibuat oleh</td>
      <td style="border:0.3pt solid #000; font-size:4pt; font-weight:bold; padding:0.5mm;">Mengetahui</td>
    </tr>
    <tr>
      <td style="height:13mm; border:0.3pt solid #000; vertical-align:bottom; font-size:3pt; color:#555; padding:0.3mm;">TTD, Nama dan Tingkat Jenjang Kompetensi Penguji</td>
      <td style="height:13mm; border:0.3pt solid #000; vertical-align:bottom; font-size:3pt; color:#555; padding:0.3mm;">TTD, Nama dan Jabatan Penanggung Jawab Unit Pelaksana Uji Berkala</td>
    </tr>
  </table>
</td>

</tr>
</table>
</body>
</html>
