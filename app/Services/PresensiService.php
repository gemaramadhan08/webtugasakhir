<?php

namespace App\Services;

use App\Models\Presensi;
use App\Models\User;
use Carbon\Carbon;

class PresensiService
{
    /**
     * Mencatat presensi masuk atau pulang untuk seorang karyawan.
     *
     * @return array{success: bool, action?: string, presensi?: Presensi, message: string}
     */
    public function recordAttendance(User $user, string $method = 'qr_scan', ?string $catatan = null): array
    {
        $now = now();
        $today = $now->toDateString();

        $user->loadMissing('shift');
        $presensi = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        // Kasus 1: Belum ada catatan hari ini -> Absen Masuk (Clock-In)
        if (! $presensi) {
            $shift = $user->shift;
            $jamMasukJadwal = $shift?->jam_masuk ?? '08:00:00';
            $toleransiMenit = $shift?->toleransi_menit ?? 15;

            $jadwalMulai = Carbon::parse($today . ' ' . $jamMasukJadwal);
            $batasToleransi = $jadwalMulai->copy()->addMinutes($toleransiMenit);

            $status = 'tepat_waktu';
            $terlambatMenit = 0;

            if ($now->greaterThan($batasToleransi)) {
                $status = 'terlambat';
                $terlambatMenit = (int) $jadwalMulai->diffInMinutes($now);
            }

            $presensi = Presensi::create([
                'user_id' => $user->id,
                'shift_id' => $shift?->id,
                'tanggal' => $today,
                'jam_masuk' => $now->format('H:i:s'),
                'status' => $status,
                'terlambat_menit' => $terlambatMenit,
                'metode_masuk' => $method,
                'catatan' => $catatan,
            ]);

            $statusLabel = $status === 'tepat_waktu'
                ? 'Tepat Waktu'
                : "Terlambat {$terlambatMenit} menit";

            return [
                'success' => true,
                'action' => 'masuk',
                'presensi' => $presensi,
                'message' => "Absen Masuk berhasil pada {$now->format('H:i')} WIB ({$statusLabel}).",
            ];
        }

        // Kasus 2: Tercatat Izin hari ini
        if ($presensi->status === 'izin') {
            return [
                'success' => false,
                'message' => 'Anda tercatat sedang Izin/Cuti pada hari ini.',
            ];
        }

        // Kasus 3: Sudah Absen Masuk, belum Absen Pulang -> Absen Pulang (Clock-Out)
        if ($presensi->jam_masuk && ! $presensi->jam_pulang) {
            $presensi->update([
                'jam_pulang' => $now->format('H:i:s'),
                'metode_pulang' => $method,
                'catatan' => $catatan ? trim(($presensi->catatan ? $presensi->catatan . ' | ' : '') . $catatan) : $presensi->catatan,
            ]);

            return [
                'success' => true,
                'action' => 'pulang',
                'presensi' => $presensi->fresh(),
                'message' => "Absen Pulang berhasil pada {$now->format('H:i')} WIB. Durasi kerja: {$presensi->fresh()->durasi_kerja}.",
            ];
        }

        // Kasus 4: Sudah Absen Masuk dan Pulang
        return [
            'success' => false,
            'message' => 'Anda sudah menyelesaikan presensi masuk dan pulang untuk hari ini.',
        ];
    }

    /**
     * Membangun data rekapitulasi laporan presensi bulanan per karyawan.
     */
    public function buildMonthlyReport(string $bulan): array
    {
        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }

        [$year, $month] = explode('-', $bulan);
        $periodeCarbon = Carbon::createFromDate((int) $year, (int) $month, 1);

        $karyawans = User::where('role', 'karyawan')
            ->with(['shift', 'presensis' => function ($q) use ($year, $month) {
                $q->whereYear('tanggal', $year)
                    ->whereMonth('tanggal', $month)
                    ->orderBy('tanggal');
            }])
            ->orderBy('name')
            ->get();

        $rekap = $karyawans->map(function (User $karyawan) {
            $rows = $karyawan->presensis;
            return [
                'karyawan' => $karyawan,
                'tepat_waktu' => $rows->where('status', 'tepat_waktu')->count(),
                'terlambat' => $rows->where('status', 'terlambat')->count(),
                'izin' => $rows->where('status', 'izin')->count(),
                'alpha' => $rows->where('status', 'alpha')->count(),
                'total_hadir' => $rows->whereIn('status', ['tepat_waktu', 'terlambat'])->count(),
                'total_menit_telat' => (int) $rows->sum('terlambat_menit'),
            ];
        });

        $detailLogs = Presensi::with(['user', 'shift'])
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->orderByDesc('tanggal')
            ->orderBy('user_id')
            ->get();

        return [
            'bulan' => $bulan,
            'periodeLabel' => $periodeCarbon->translatedFormat('F Y'),
            'rekap' => $rekap,
            'detailLogs' => $detailLogs,
        ];
    }
}
