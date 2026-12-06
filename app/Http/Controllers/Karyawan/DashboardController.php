<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\PengajuanIzin;
use App\Models\Presensi;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $user->load('shift');

        $totalPengajuan = $user->pengajuanIzins()->count();
        $totalPending = $user->pengajuanIzins()->where('status', 'pending')->count();
        $totalDisetujui = $user->pengajuanIzins()->where('status', 'disetujui')->count();
        $recentIzins = $user->pengajuanIzins()->latest()->take(5)->get();

        $presensiHariIni = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        $hadirBulanIni = Presensi::where('user_id', $user->id)
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->whereIn('status', ['tepat_waktu', 'terlambat'])
            ->count();

        return view('karyawan.dashboard', compact(
            'totalPengajuan',
            'totalPending',
            'totalDisetujui',
            'recentIzins',
            'presensiHariIni',
            'hadirBulanIni'
        ));
    }
}
