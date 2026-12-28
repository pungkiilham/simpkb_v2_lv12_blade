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
 * Export Log Perubahan Sistem (28 Des 2026) — Excel dari tabel update_logs
 * (kartu "Log Perubahan Sistem" di Halaman Vendor). Prepared untuk kebutuhan
 * laporan/audit ("jaga-jaga kalau diminta").
 */
class UpdateLogExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles
{
    protected $data;
    protected $rowNumber = 0;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            ['Log Perubahan Sistem - SIM PKB'],
            ['Dicetak: ' . Carbon::now()->translatedFormat('d F Y H:i') . ' WIB'],
            [],
            ['No', 'Tanggal', 'Kategori', 'Judul', 'Deskripsi', 'Oleh'],
        ];
    }

    public function map($log): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $log->tanggal ? Carbon::parse($log->tanggal)->format('d/m/Y') : '-',
            $log->kategori ?? '-',
            $log->judul ?? '-',
            $log->deskripsi ?? '-',
            $log->oleh ?? 'Tim Pengembang',
        ];
    }

    public function title(): string
    {
        return 'Log Perubahan';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            4 => ['font' => ['bold' => true], 'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']]],
        ];
    }
}