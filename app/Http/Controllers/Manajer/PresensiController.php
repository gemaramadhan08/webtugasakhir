<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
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

        $today = now()->toDateString();
        $totalAnggotaAktif = User::where('role', 'karyawan')->where('status', 'aktif')->count();
        $hadirHariIni = Presensi::whereDate('tanggal', $today)->whereIn('status', ['tepat_waktu', 'terlambat'])->count();
        $tepatWaktuHariIni = Presensi::whereDate('tanggal', $today)->where('status', 'tepat_waktu')->count();
        $terlambatHariIni = Presensi::whereDate('tanggal', $today)->where('status', 'terlambat')->count();

        return view('manajer.presensi.index', compact(
            'presensis',
            'totalAnggotaAktif',
            'hadirHariIni',
            'tepatWaktuHariIni',
            'terlambatHariIni'
        ));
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
        $filename = 'rekap-presensi-tim-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Tanggal', 'Nama Karyawan', 'Jabatan', 'Shift', 'Jam Masuk', 'Jam Pulang', 'Durasi Kerja', 'Status', 'Keterlambatan (Menit)', 'Metode Masuk']);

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
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function print(Request $request)
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $report = $this->presensiService->buildMonthlyReport($bulan);
        $backRoute = route('manajer.presensi.index');

        return view('reports.presensi-bulanan', array_merge($report, compact('backRoute')));
    }
}
