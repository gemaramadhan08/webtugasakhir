<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\PengajuanIzin;
use App\Models\Presensi;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class PersetujuanIzinController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanIzin::with(['user', 'approver'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $izins = $query->paginate(10)->withQueryString();

        $countPending = PengajuanIzin::where('status', 'pending')->count();
        $countApproved = PengajuanIzin::where('status', 'disetujui')->count();
        $countRejected = PengajuanIzin::where('status', 'ditolak')->count();

        return view('manajer.izin.index', compact('izins', 'countPending', 'countApproved', 'countRejected'));
    }

    public function show(PengajuanIzin $izin)
    {
        $izin->load(['user.shift', 'approver']);
        return view('manajer.izin.show', compact('izin'));
    }

    public function updateStatus(Request $request, PengajuanIzin $izin)
    {
        $validated = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_manajer' => 'nullable|string|max:500',
        ]);

        $validated['disetujui_oleh'] = auth()->id();

        $izin->update($validated);
        $izin->loadMissing('user');

        $periode = CarbonPeriod::create($izin->tanggal_mulai, $izin->tanggal_selesai);

        if ($validated['status'] === 'disetujui') {
            foreach ($periode as $tanggal) {
                $existing = Presensi::where('user_id', $izin->user_id)
                    ->whereDate('tanggal', $tanggal->toDateString())
                    ->first();

                // Jangan menimpa jika karyawan sudah tercatat hadir pada tanggal tersebut
                if (! $existing || $existing->status === 'izin' || $existing->status === 'alpha') {
                    Presensi::updateOrCreate(
                        [
                            'user_id' => $izin->user_id,
                            'tanggal' => $tanggal->toDateString(),
                        ],
                        [
                            'shift_id' => $izin->user?->shift_id,
                            'jam_masuk' => null,
                            'jam_pulang' => null,
                            'status' => 'izin',
                            'terlambat_menit' => 0,
                            'metode_masuk' => 'izin_disetujui',
                            'metode_pulang' => null,
                            'catatan' => ucfirst($izin->jenis) . ': ' . $izin->alasan,
                        ]
                    );
                }
            }
        } else {
            // Jika sebelumnya pernah disetujui lalu diubah ke ditolak, bersihkan entri izin otomatisnya
            foreach ($periode as $tanggal) {
                Presensi::where('user_id', $izin->user_id)
                    ->whereDate('tanggal', $tanggal->toDateString())
                    ->where('status', 'izin')
                    ->where('metode_masuk', 'izin_disetujui')
                    ->delete();
            }
        }

        $statusText = $validated['status'] === 'disetujui' ? 'disetujui' : 'ditolak';
        return redirect()->route('manajer.izin.index')->with('success', "Pengajuan izin berhasil {$statusText}.");
    }
}
