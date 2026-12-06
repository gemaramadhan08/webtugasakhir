<?php

namespace Database\Seeders;

use App\Models\Presensi;
use App\Models\QrToken;
use App\Models\User;
use Illuminate\Database\Seeder;

class PresensiSeeder extends Seeder
{
    public function run(): void
    {
        $karyawans = User::where('role', 'karyawan')->with('shift')->get();
        $admin = User::where('role', 'admin')->first();

        if ($karyawans->isEmpty()) {
            return;
        }

        // Buat 1 token QR aktif contoh
        if (! QrToken::valid()->exists()) {
            QrToken::generateToken($admin?->id, 'auto', 60);
        }

        // Contoh data 2 hari kerja sebelumnya agar halaman monitoring langsung berisi riwayat realistis
        $dates = [
            now()->subDays(2)->toDateString(),
            now()->subDays(1)->toDateString(),
        ];

        foreach ($dates as $index => $tanggal) {
            foreach ($karyawans as $kIndex => $karyawan) {
                $isLate = ($kIndex + $index) % 3 === 1;

                Presensi::updateOrCreate(
                    [
                        'user_id' => $karyawan->id,
                        'tanggal' => $tanggal,
                    ],
                    [
                        'shift_id' => $karyawan->shift_id,
                        'jam_masuk' => $isLate ? '08:25:00' : '07:52:00',
                        'jam_pulang' => '17:05:00',
                        'status' => $isLate ? 'terlambat' : 'tepat_waktu',
                        'terlambat_menit' => $isLate ? 25 : 0,
                        'metode_masuk' => 'qr_scan',
                        'metode_pulang' => 'qr_scan',
                        'catatan' => $isLate ? 'Macet di jalan' : null,
                    ]
                );
            }
        }
    }
}
