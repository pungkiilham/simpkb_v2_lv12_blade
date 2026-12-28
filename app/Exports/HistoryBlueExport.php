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
 * Export History BLUE (28 Des 2026) — Excel dari hasil query union
 * datapengujian (aktif) + datapengujian_arsip SESUAI FILTER yang aktif di halaman.
 * Kolom metadata saja (tanpa blob foto — pelajaran insiden BLUE 28 Des 2026).
 */
class HistoryBlueExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles
{
    protected $data;
    protected $sumber;
    protected $rowNumber = 0;

    public function __construct($data, string $sumber)
    {
        $this->data = $data;
        $this->sumber = $sumber;
    }

    public function collection()
    {
        // WAJIB Collection (bukan array): Sheet::fromCollection() memanggil
        // ->collection()->all() — array dari DB::select bikin Error 500.
        return collect($this->data);
    }

    public function headings(): array
    {
        $label = ['semua' => 'Semua Sumber', 'aktif' => 'Hanya Aktif', 'arsip' => 'Hanya Arsip'][$this->sumber] ?? 'Semua Sumber';

        return [
            ['History BLUE - ' . $label],
            ['Dicetak: ' . Carbon::now()->translatedFormat('d F Y H:i') . ' WIB'],
            [],
            ['No', 'Sumber', 'Tgl Uji', 'Nouji', 'No Registrasi', 'Nama', 'Merek / Tipe', 'Jenis', 'Status', 'Diarsipkan Pada'],
        ];
    }

    public function map($r): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $r->sumber === 'aktif' ? 'AKTIF' : 'ARSIP',
            $r->tgluji_parsed ? Carbon::parse($r->tgluji_parsed)->format('d/m/Y') : ($r->tgluji ?: '-'),
            $r->nouji ?: '-',
            $r->noregistrasikendaraan ?: '-',
            $r->nama ?: '-',
            trim(($r->merek ?? '') . ' / ' . ($r->tipe ?? ''), ' /') ?: '-',
            $r->jenis ?: '-',
            $r->statuspenerbitan ?: '-',
            $r->diarsipkan_pada ? Carbon::parse($r->diarsipkan_pada)->format('d/m/Y H:i') : '-',
        ];
    }

    public function title(): string
    {
        return 'History BLUE';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            4 => ['font' => ['bold' => true], 'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']]],
        ];
    }
}