<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\QrToken;
use App\Models\User;
use App\Services\PresensiService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PresensiController extends Controller
{
    public function __construct(private readonly PresensiService $presensiService) {}

    public function index(Request $request)
    {
        $query = Presensi::with(['user', 'shift'])->orderByDesc('tanggal')->orderByDesc('jam_masuk');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        } elseif ($request->filled('bulan') && preg_match('/^\d{4}-\d{2}$/', $request->bulan)) {
            [$year, $month] = explode('-', $request->bulan);
            $query->whereYear('tanggal', $year)->whereMonth('tanggal', $month);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        $presensis = $query->paginate(12)->withQueryString();

        // Statistik Hari Ini
        $today = now()->toDateString();
        $totalKaryawanAktif = User::where('role', 'karyawan')->where('status', 'aktif')->count();
        $hadirHariIni = Presensi::whereDate('tanggal', $today)->whereIn('status', ['tepat_waktu', 'terlambat'])->count();
        $tepatWaktuHariIni = Presensi::whereDate('tanggal', $today)->where('status', 'tepat_waktu')->count();
        $terlambatHariIni = Presensi::whereDate('tanggal', $today)->where('status', 'terlambat')->count();
        $belumAbsenHariIni = max(0, $totalKaryawanAktif - $hadirHariIni);

        return view('admin.presensi.index', compact(
            'presensis',
            'totalKaryawanAktif',
            'hadirHariIni',
            'tepatWaktuHariIni',
            'terlambatHariIni',
            'belumAbsenHariIni'
        ));
    }

    public function create()
    {
        $karyawans = User::where('role', 'karyawan')->with('shift')->orderBy('name')->get();
        return view('admin.presensi.create', compact('karyawans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_pulang' => 'nullable|date_format:H:i',
            'status' => 'required|in:tepat_waktu,terlambat,izin,alpha',
            'terlambat_menit' => 'required|integer|min:0|max:600',
            'catatan' => 'nullable|string|max:500',
        ]);

        $exists = Presensi::where('user_id', $validated['user_id'])
            ->whereDate('tanggal', $validated['tanggal'])
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'Data presensi untuk karyawan dan tanggal tersebut sudah tercatat.');
        }

        $karyawan = User::findOrFail($validated['user_id']);

        Presensi::create([
            'user_id' => $validated['user_id'],
            'shift_id' => $karyawan->shift_id,
            'tanggal' => $validated['tanggal'],
            'jam_masuk' => $validated['jam_masuk'] ? $validated['jam_masuk'] . ':00' : null,
            'jam_pulang' => $validated['jam_pulang'] ? $validated['jam_pulang'] . ':00' : null,
            'status' => $validated['status'],
            'terlambat_menit' => $validated['status'] === 'terlambat' ? $validated['terlambat_menit'] : 0,
            'metode_masuk' => 'admin_manual',
            'metode_pulang' => $validated['jam_pulang'] ? 'admin_manual' : null,
            'catatan' => $validated['catatan'],
        ]);

        return redirect()->route('admin.presensi.index')->with('success', 'Data presensi manual berhasil ditambahkan.');
    }

    public function edit(Presensi $presensi)
    {
        $presensi->load(['user', 'shift']);
        return view('admin.presensi.edit', compact('presensi'));
    }

    public function update(Request $request, Presensi $presensi)
    {
        $validated = $request->validate([
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_pulang' => 'nullable|date_format:H:i',
            'status' => 'required|in:tepat_waktu,terlambat,izin,alpha',
            'terlambat_menit' => 'required|integer|min:0|max:600',
            'catatan' => 'nullable|string|max:500',
        ]);

        $presensi->update([
            'jam_masuk' => $validated['jam_masuk'] ? $validated['jam_masuk'] . ':00' : null,
            'jam_pulang' => $validated['jam_pulang'] ? $validated['jam_pulang'] . ':00' : null,
            'status' => $validated['status'],
            'terlambat_menit' => $validated['status'] === 'terlambat' ? $validated['terlambat_menit'] : 0,
            'metode_pulang' => $validated['jam_pulang'] ? ($presensi->metode_pulang ?? 'admin_koreksi') : null,
            'catatan' => $validated['catatan'],
        ]);

        return redirect()->route('admin.presensi.index')->with('success', 'Data presensi berhasil dikoreksi.');
    }

    public function kiosk()
    {
        $activeToken = QrToken::valid()->latest()->first();

        if (! $activeToken) {
            $activeToken = QrToken::generateToken(auth()->id(), 'auto', 5);
        }

        $recentScans = Presensi::with(['user', 'shift'])
            ->whereDate('tanggal', now()->toDateString())
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        return view('admin.presensi.kiosk', compact('activeToken', 'recentScans'));
    }

    public function refreshQr()
    {
        $newToken = QrToken::generateToken(auth()->id(), 'auto', 5);

        $recentScans = Presensi::with(['user', 'shift'])
            ->whereDate('tanggal', now()->toDateString())
            ->orderByDesc('updated_at')
            ->take(6)
            ->get()
            ->map(function ($p) {
                return [
                    'nama' => $p->user->name,
                    'jabatan' => $p->user->jabatan ?? 'Karyawan',
                    'jam_masuk' => $p->jam_masuk ? substr($p->jam_masuk, 0, 5) : '-',
                    'jam_pulang' => $p->jam_pulang ? substr($p->jam_pulang, 0, 5) : '-',
                    'status' => $p->status,
                    'terlambat_menit' => $p->terlambat_menit,
                    'aktivitas' => $p->jam_pulang ? 'Absen Pulang' : 'Absen Masuk',
                ];
            });

        return response()->json([
            'token' => $newToken->token,
            'expires_at' => $newToken->expires_at->format('H:i:s'),
            'recent_scans' => $recentScans,
        ]);
    }

    public function print(Request $request)
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $report = $this->presensiService->buildMonthlyReport($bulan);
        $backRoute = route('admin.presensi.index');

        return view('reports.presensi-bulanan', array_merge($report, compact('backRoute')));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = Presensi::with(['user', 'shift'])->orderByDesc('tanggal')->orderByDesc('jam_masuk');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        } elseif ($request->filled('bulan') && preg_match('/^\d{4}-\d{2}$/', $request->bulan)) {
            [$year, $month] = explode('-', $request->bulan);
            $query->whereYear('tanggal', $year)->whereMonth('tanggal', $month);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $records = $query->get();
        $filename = 'rekap-presensi-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Tanggal', 'Nama Karyawan', 'Jabatan', 'Shift', 'Jam Masuk', 'Jam Pulang', 'Durasi Kerja', 'Status', 'Keterlambatan (Menit)', 'Metode Masuk', 'Catatan']);

            foreach ($records as $row) {
                fputcsv($handle, [
                    $row->tanggal->format('Y-m-d'),
                    $row->user->name ?? '-',
                    $row->user->jabatan ?? '-',
                    $row->shift?->nama_shift ?? 'Reguler',
                    $row->jam_masuk ?? '-',
                    $row->jam_pulang ?? '-',
                    $row->durasi_kerja,
                    str_replace('_', ' ', ucfirst($row->status)),
                    $row->terlambat_menit,
                    $row->metode_masuk ?? '-',
                    $row->catatan ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(Presensi $presensi)
    {
        $presensi->delete();
        return back()->with('success', 'Data presensi berhasil dihapus.');
    }
}
