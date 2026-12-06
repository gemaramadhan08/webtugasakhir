<?php

namespace Database\Seeders;

use App\Models\PengajuanIzin;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengajuanIzinSeeder extends Seeder
{
    public function run(): void
    {
        $karyawan1 = User::where('email', 'karyawan@gmail.com')->first();
        $karyawan2 = User::where('email', 'siti@gmail.com')->first();
        $karyawan3 = User::where('email', 'reza@gmail.com')->first();
        $manajer = User::where('email', 'manajer@gmail.com')->first();

        if ($karyawan1) {
            PengajuanIzin::updateOrCreate(
                [
                    'user_id' => $karyawan1->id,
                    'tanggal_mulai' => '2026-12-01',
                    'tanggal_selesai' => '2026-12-02',
                ],
                [
                    'jenis' => 'cuti',
                    'alasan' => 'Keperluan keluarga di luar kota.',
                    'status' => 'pending',
                ]
            );
        }

        if ($karyawan2 && $manajer) {
            PengajuanIzin::updateOrCreate(
                [
                    'user_id' => $karyawan2->id,
                    'tanggal_mulai' => '2026-11-20',
                    'tanggal_selesai' => '2026-11-20',
                ],
                [
                    'jenis' => 'izin',
                    'alasan' => 'Menghadiri wisuda adik kandung.',
                    'status' => 'disetujui',
                    'catatan_manajer' => 'Disetujui. Harap selesaikan laporan sebelum cuti.',
                    'disetujui_oleh' => $manajer->id,
                ]
            );
        }

        if ($karyawan3 && $manajer) {
            PengajuanIzin::updateOrCreate(
                [
                    'user_id' => $karyawan3->id,
                    'tanggal_mulai' => '2026-11-15',
                    'tanggal_selesai' => '2026-11-16',
                ],
                [
                    'jenis' => 'sakit',
                    'alasan' => 'Demam tinggi dan istirahat dokter.',
                    'status' => 'disetujui',
                    'catatan_manajer' => 'Surat dokter telah diterima dan terverifikasi.',
                    'disetujui_oleh' => $manajer->id,
                ]
            );
        }
    }
}
