<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Export Laporan Pelayanan — 26 Des 2026: periode = tanggal awal s/d akhir
 * (menggantikan bulan/tahun); semantik hasil dibetulkan (2=Lulus, 1=Tidak
 * Lulus, 3=Dalam Proses); kolom tgl Mati Uji pakai nama kolom benar
 * (tanggal_mati_uji — sebelumnya 'tgl_mati_uji' yang tidak ada → selalu '-').
 */
class LaporanPelayananExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles
{
    protected $data;
    protected $summary;
    protected $tglAwal;
    protected $tglAkhir;
    protected $rowNumber = 0;

    public function __construct($data, $summary, $tglAwal, $tglAkhir)
    {
        $this->data = $data;
        $this->summary = $summary;
        $this->tglAwal = $tglAwal;
        $this->tglAkhir = $tglAkhir;
    }

    public function collection()
    {
        return $this->data;
    }

    private function periode(): string
    {
        return $this->tglAwal->translatedFormat('d M Y') . ' s/d ' . $this->tglAkhir->translatedFormat('d M Y');
    }

    public function headings(): array
    {
        return [
            ['Laporan Pelayanan - ' . $this->periode()],
            [],
            ['RINGKASAN DATA'],
            ['Pendaftaran Diterima', $this->summary['pendaftaran']['diterima']],
            ['Pendaftaran Ditolak', $this->summary['pendaftaran']['ditolak']],
            ['Total Pendaftaran', $this->summary['pendaftaran']['total']],
            [],
            ['Pengujian Baru', $this->summary['jenis_pengujian']['baru']],
            ['Pengujian Berkala', $this->summary['jenis_pengujian']['berkala']],
            ['Pengujian Mutasi', $this->summary['jenis_pengujian']['mutasi']],
            ['Numpang Uji', $this->summary['jenis_pengujian']['numpang_uji']],
            ['Lain-lain', $this->summary['jenis_pengujian']['lain']],
            [],
            ['Hasil Uji Lulus', $this->summary['hasil_uji']['lulus']],
            ['Hasil Uji Tidak Lulus', $this->summary['hasil_uji']['tidak_lulus']],
            ['Belum/Dalam Proses', $this->summary['hasil_uji']['belum_uji']],
            [],
            [],
            ['DETAIL DATA PELAYANAN'],
            [
                'No',
                'Jenis Pemilik',
                'Nama Pemilik',
                'No KTP',
                'No WA',
                'No Polisi',
                'No Rangka',
                'No Uji',
                'Jenis Kendaraan',
                'Tgl Daftar',
                'Tgl Uji',
                'Tgl Mati Uji',
                'Status Pendaftaran',
                'Status Pengujian'
            ]
        ];
    }

    public function map($pengujian): array
    {
        $this->rowNumber++;

        $kendaraan = $pengujian->pendaftaran->kendaraan ?? null;
        $pendaftaran = $pengujian->pendaftaran;

        $statusPendaftaran = $pendaftaran->status_pendaftaran == 1 ? 'Diterima' : 'Ditolak';

        // Semantik benar (26 Des 2026): 2=Lulus, 1=Tidak Lulus, 3=Dalam Proses
        $statusPengujian = 'Belum';
        if ($pengujian->hasil_pengujian == 2) {
            $statusPengujian = 'Lulus';
        } elseif ($pengujian->hasil_pengujian == 1) {
            $statusPengujian = 'Tidak Lulus';
        } elseif ($pengujian->hasil_pengujian == 3) {
            $statusPengujian = 'Dalam Proses';
        }

        return [
            $this->rowNumber,
            $kendaraan->jenisPemilik->name ?? '-',
            $kendaraan->nama_pemilik ?? '-',
            $kendaraan->nomor_identitas ?? '-',
            $kendaraan->nomor_wa ?? '-',
            $kendaraan->nomor_kendaraan ?? '-',
            $kendaraan->nomor_rangka ?? '-',
            $kendaraan->nomor_uji ?? '-',
            $kendaraan->jenisKendaraan->name ?? '-',
            $pendaftaran->created_at ? Carbon::parse($pendaftaran->created_at)->format('d-m-Y') : '-',
            $pengujian->created_at ? Carbon::parse($pengujian->created_at)->format('d-m-Y') : '-',
            ($kendaraan->tanggal_mati_uji ?? null) ? Carbon::parse($kendaraan->tanggal_mati_uji)->format('d-m-Y') : '-',
            $statusPendaftaran,
            $statusPengujian
        ];
    }

    public function title(): string
    {
        return 'Laporan Pelayanan';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            3 => ['font' => ['bold' => true]],
            19 => ['font' => ['bold' => true]],
            20 => ['font' => ['bold' => true], 'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']]],
        ];
    }
}
