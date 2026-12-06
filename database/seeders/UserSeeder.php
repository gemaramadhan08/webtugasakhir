<?php

namespace Database\Seeders;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $shiftReguler = Shift::where('nama_shift', 'Shift Reguler (Office)')->first();
        $shiftPagi = Shift::where('nama_shift', 'Shift Pagi')->first();

        // 1. Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'nomor_telepon' => '081234567890',
                'jabatan' => 'Head of HR & Admin',
                'shift_id' => $shiftReguler?->id,
                'status' => 'aktif',
                'tanggal_bergabung' => '2023-01-15',
            ]
        );

        // 2. Manajer
        User::updateOrCreate(
            ['email' => 'manajer@gmail.com'],
            [
                'name' => 'Bambang Supriyadi',
                'password' => Hash::make('password'),
                'role' => 'manajer',
                'nomor_telepon' => '081298765432',
                'jabatan' => 'Operations Manager',
                'shift_id' => $shiftReguler?->id,
                'status' => 'aktif',
                'tanggal_bergabung' => '2023-03-01',
            ]
        );

        // 3. Karyawan 1 (Default login)
        User::updateOrCreate(
            ['email' => 'karyawan@gmail.com'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make('password'),
                'role' => 'karyawan',
                'nomor_telepon' => '085712345678',
                'jabatan' => 'Junior Software Engineer',
                'shift_id' => $shiftReguler?->id,
                'status' => 'aktif',
                'tanggal_bergabung' => '2024-02-10',
            ]
        );

        // 4. Karyawan 2
        User::updateOrCreate(
            ['email' => 'siti@gmail.com'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role' => 'karyawan',
                'nomor_telepon' => '087890123456',
                'jabatan' => 'Marketing Specialist',
                'shift_id' => $shiftPagi?->id,
                'status' => 'aktif',
                'tanggal_bergabung' => '2024-05-15',
            ]
        );

        // 5. Karyawan 3
        User::updateOrCreate(
            ['email' => 'reza@gmail.com'],
            [
                'name' => 'Reza Pratama',
                'password' => Hash::make('password'),
                'role' => 'karyawan',
                'nomor_telepon' => '089611223344',
                'jabatan' => 'UI/UX Designer',
                'shift_id' => $shiftReguler?->id,
                'status' => 'aktif',
                'tanggal_bergabung' => '2024-08-01',
            ]
        );
    }
}
