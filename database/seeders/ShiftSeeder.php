<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        Shift::updateOrCreate(
            ['nama_shift' => 'Shift Reguler (Office)'],
            [
                'jam_masuk' => '08:00:00',
                'jam_pulang' => '17:00:00',
                'toleransi_menit' => 15,
                'keterangan' => 'Jadwal jam kerja standar operasional kantor.',
            ]
        );

        Shift::updateOrCreate(
            ['nama_shift' => 'Shift Pagi'],
            [
                'jam_masuk' => '06:00:00',
                'jam_pulang' => '14:00:00',
                'toleransi_menit' => 10,
                'keterangan' => 'Jadwal kerja operasional pagi.',
            ]
        );

        Shift::updateOrCreate(
            ['nama_shift' => 'Shift Siang'],
            [
                'jam_masuk' => '14:00:00',
                'jam_pulang' => '22:00:00',
                'toleransi_menit' => 10,
                'keterangan' => 'Jadwal kerja operasional sore/malam.',
            ]
        );
    }
}
