<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Export riwayat Rekom Langsung (29 Des 2026) — audit trail aksi vendor
 * (cek status / proses) ke API kementrian. collection() WAJIB Collection
 * (Sheet::fromCollection() memanggil ->all()).
 */
class RekomLangsungExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles
{
    protected Collection $data;
    protected $rowNumber = 0;

    public function __construct($data)
    {
        // Terima array maupun Collection — selalu dibungkus collect()
        $this->data = $data instanceof Collection ? $data : collect($data);
    }

    public function collection(): Collection
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            ['Riwayat Rekom Langsung - SIM PKB'],
            ['Dicetak: ' . Carbon::now()->translatedFormat('d F Y H:i') . ' WIB'],
            [],
            ['No', 'Waktu', 'Vendor', 'Nopol', 'Nouji', 'Nama Pemilik', 'Jenis Layanan', 'Area Tujuan', 'Aksi', 'Hasil', 'Pesan Kemenhub'],
        ];
    }

    public function map($r): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $r->created_at ? Carbon::parse($r->created_at)->format('d/m/Y H:i:s') : '-',
            $r->user_name ?? '-',
            $r->nopol ?? '-',
            $r->nouji ?? '-',
            $r->nama_pemilik ?? '-',
            $r->jenis_label ?? '-',
            $r->area_code_tujuan ?? '-',
            $r->aksi === 'kirim' ? 'KIRIM REKOM' : ($r->aksi === 'proses' ? 'PROSES REKOM' : 'CEK STATUS'),
            $r->success ? 'BERHASIL' : 'GAGAL',
            $r->message ?? '-',
        ];
    }

    public function title(): string
    {
        return 'Rekom Langsung';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            4 => ['font' => ['bold' => true], 'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']]],
        ];
    }
}