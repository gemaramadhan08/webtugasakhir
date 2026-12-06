<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\QrToken;
use App\Services\PresensiService;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function __construct(private readonly PresensiService $presensiService) {}

    public function index(Request $request)
    {
        $user = auth()->user();
        $user->load('shift');

        $today = now()->toDateString();
        $presensiHariIni = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        $bulan = $request->input('bulan', now()->format('Y-m'));
        $query = Presensi::with('shift')
            ->where('user_id', $user->id)
            ->orderByDesc('tanggal');

        if ($bulan && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            [$year, $month] = explode('-', $bulan);
            $query->whereYear('tanggal', $year)->whereMonth('tanggal', $month);
        }

        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));
            $query->where(function ($q) use ($search) {
                $q->where('status', 'like', "%{$search}%")
                  ->orWhere('metode_masuk', 'like', "%{$search}%")
                  ->orWhere('catatan', 'like', "%{$search}%");
            });
        }

        $riwayatPresensi = $query->paginate(10)->withQueryString();

        // Statistik bulanan pribadi
        $baseStat = Presensi::where('user_id', $user->id);
        if ($bulan && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            [$year, $month] = explode('-', $bulan);
            $baseStat->whereYear('tanggal', $year)->whereMonth('tanggal', $month);
        }

        $totalHadir = (clone $baseStat)->whereIn('status', ['tepat_waktu', 'terlambat'])->count();
        $totalTepatWaktu = (clone $baseStat)->where('status', 'tepat_waktu')->count();
        $totalTerlambat = (clone $baseStat)->where('status', 'terlambat')->count();

        return view('karyawan.presensi.index', compact(
            'presensiHariIni',
            'riwayatPresensi',
            'bulan',
            'totalHadir',
            'totalTepatWaktu',
            'totalTerlambat'
        ));
    }

    public function scan(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required|string|max:64',
            'catatan' => 'nullable|string|max:255',
        ]);

        $tokenCode = strtoupper(trim($validated['token']));

        $qrToken = QrToken::valid()
            ->where('token', $tokenCode)
            ->first();

        if (! $qrToken) {
            $message = 'Kode QR tidak valid atau sudah kedaluwarsa. Pastikan Anda memindai QR terbaru dari layar kantor.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return back()->with('error', $message);
        }

        $result = $this->presensiService->recordAttendance(
            auth()->user(),
            'qr_scan',
            $validated['catatan'] ?? null
        );

        if (! $result['success']) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $result['message']], 422);
            }
            return back()->with('error', $result['message']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'action' => $result['action'],
                'message' => $result['message'],
                'presensi' => $result['presensi'],
            ]);
        }

        return redirect()->route('karyawan.presensi.index')->with('success', $result['message']);
    }

    public function manual(Request $request)
    {
        $validated = $request->validate([
            'catatan' => 'nullable|string|max:255',
        ]);

        $result = $this->presensiService->recordAttendance(
            auth()->user(),
            'manual',
            $validated['catatan'] ?? null
        );

        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        return redirect()->route('karyawan.presensi.index')->with('success', $result['message']);
    }
}
