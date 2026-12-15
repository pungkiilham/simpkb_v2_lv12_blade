<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;
use App\Models\Pengujian;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Total active kendaraan
        $totalKendaraan = Kendaraan::where('active', 1)->count();

        // Pengujian results: 2 => lulus, 3 => dalam proses, 1 => tidak lulus
        $lulus = Pengujian::where('hasil_pengujian', 2)->count();
        $dalamProses = Pengujian::where('hasil_pengujian', 3)->count();
        $tidakLulus = Pengujian::where('hasil_pengujian', 1)->count();

        // Recent activities: latest 10 pengujian with kendaraan relation
        $recentActivities = Pengujian::with('kendaraan')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('pages.dashboard', compact('totalKendaraan', 'lulus', 'dalamProses', 'tidakLulus', 'recentActivities'));
    }
}
