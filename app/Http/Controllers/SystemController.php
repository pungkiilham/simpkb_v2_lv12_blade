<?php

namespace App\Http\Controllers;

use App\Models\ServerMonitorLog;
use Illuminate\Http\Request;

class SystemController extends Controller
{
    // Shell Blade + island Livewire (pola terbukti: full-page component
    // tanpa layout jatuh ke default View [app] yang tidak ada).

    /** Halaman Monitor Server (menu 40, read-only, vendor-only). */
    public function monitor()
    {
        return view('livewire.system.shells.server-monitor');
    }

    /** Export CSV log monitor per menit utk tanggal terpilih (menu 40). */
    public function export(Request $request)
    {
        abort_unless(auth()->user()->canView(40), 403, 'Tidak punya hak akses monitor server.');

        $tanggal = (string) $request->query('tanggal', '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $tanggal = now()->format('Y-m-d');
        }
        $filename = 'monitor-server-' . $tanggal . '.csv';

        return response()->streamDownload(function () use ($tanggal) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8 agar Excel rapi
            fputcsv($out, ['Waktu', 'CPU (%)', 'RAM (%)', 'RAM pakai (MB)', 'Disk (%)', 'Load 1m', 'Sesi aktif']);
            ServerMonitorLog::query()
                ->whereDate('sampled_at', $tanggal)
                ->orderBy('sampled_at')
                ->cursor()
                ->each(function ($r) use ($out) {
                    fputcsv($out, [
                        $r->sampled_at?->format('Y-m-d H:i:s') ?? '-',
                        $r->cpu_pct ?? '-',
                        $r->ram_pct ?? '-',
                        $r->ram_used_mb ?? '-',
                        $r->disk_pct ?? '-',
                        $r->load1 ?? '-',
                        $r->sessions ?? '-',
                    ]);
                });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
