<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Models\Pendaftaran;
use App\Models\JenisPengujian;

class RiwayatController extends Controller
{
    /**
     * Display the riwayat page with filtering
     */
    public function index(Request $request)
    {
        // Get filter parameters
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $jenisLayanan = $request->input('jenis_layanan');
        $perPage = $request->input('per_page', 25);

        // Initialize empty query if no filters applied
        $pendaftarans = collect();
        $showData = false;

        // Only show data if filters are applied
        if ($startDate && $endDate) {
            $showData = true;

            $query = Pendaftaran::with([
                'kendaraan',
                'kendaraan.jenisKendaraan',
                'jenisPengujian'
            ]);

            // Apply date filter
            $query->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);

            // Apply jenis layanan filter
            if ($jenisLayanan) {
                $query->where('jenis_pengujian_id', $jenisLayanan);
            }

            // Order by latest
            $query->orderBy('created_at', 'desc');

            $pendaftarans = $query->paginate($perPage)->appends($request->query());
        }

        // Get jenis pengujian for filter dropdown
        $jenisPengujian = JenisPengujian::where('active', true)
            ->orderBy('name')
            ->get();

        return view('pages.laporan.riwayat', compact('pendaftarans', 'jenisPengujian', 'showData'));
    }

    /**
     * Export CSV based on applied filters
     */
    public function export(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $jenisLayanan = $request->input('jenis_layanan');

        if (!$startDate || !$endDate) {
            return redirect()->back()->with('error', 'Tanggal mulai dan selesai harus diisi untuk export.');
        }

        $query = Pendaftaran::with([
            'kendaraan',
            'kendaraan.jenisKendaraan',
            'jenisPengujian'
        ]);

        // Apply same filters as index
        $query->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);

        if ($jenisLayanan) {
            $query->where('jenis_pengujian_id', $jenisLayanan);
        }

        $query->orderBy('created_at', 'desc');
        $data = $query->get();

        // Generate CSV
        $filename = 'riwayat_pelayanan_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');

            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // CSV headers
            fputcsv($file, [
                'No',
                'Nama Pemilik',
                'No. Polisi',
                'No. Uji',
                'Jenis Kendaraan',
                'Jenis Pengujian',
                'Status',
                'Tanggal Pengujian'
            ]);

            // CSV data
            foreach ($data as $index => $item) {
                $status = $this->getStatusText($item->status ?? 'pending');

                fputcsv($file, [
                    $index + 1,
                    $item->kendaraan->nama_pemilik ?? '',
                    $item->kendaraan->nomor_kendaraan ?? '',
                    $item->kendaraan->nomor_uji ?? '',
                    $item->kendaraan->jenisKendaraan->name ?? '',
                    $item->jenisPengujian->name ?? '',
                    $status,
                    $item->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Convert status to readable text
     */
    private function getStatusText($status)
    {
        switch ($status) {
            case 'lulus':
                return 'Lulus';
            case 'tidak_lulus':
                return 'Tidak Lulus';
            case 'pending':
                return 'Belum / Berlangsung';
            default:
                return 'Belum / Berlangsung';
        }
    }
}
