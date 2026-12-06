<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanIzin;
use App\Models\Presensi;
use App\Models\Shift;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKaryawan = User::where('role', 'karyawan')->count();
        $totalShift = Shift::count();
        $totalPendingIzin = PengajuanIzin::where('status', 'pending')->count();
        $hadirHariIni = Presensi::whereDate('tanggal', now()->toDateString())
            ->whereIn('status', ['tepat_waktu', 'terlambat'])
            ->count();
        $recentIzins = PengajuanIzin::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalKaryawan', 'totalShift', 'totalPendingIzin', 'hadirHariIni', 'recentIzins'));
    }
}
