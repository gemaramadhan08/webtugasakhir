<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\PengajuanIzin;
use App\Models\Presensi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $totalAnggota = User::where('role', 'karyawan')->count();
        $totalPending = PengajuanIzin::where('status', 'pending')->count();
        $totalApproved = PengajuanIzin::where('status', 'disetujui')->count();
        $hadirHariIni = Presensi::whereDate('tanggal', $today)->whereIn('status', ['tepat_waktu', 'terlambat'])->count();
        $recentIzins = PengajuanIzin::with('user')->latest()->take(5)->get();

        return view('manajer.dashboard', compact('totalAnggota', 'totalPending', 'totalApproved', 'hadirHariIni', 'recentIzins'));
    }
}
