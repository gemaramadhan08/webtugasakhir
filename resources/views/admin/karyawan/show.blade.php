@extends('layouts.app')

@section('title', 'Detail Karyawan - Admin')

@section('sidebar-menu')
    <li>
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40 transition-all">
            <span>Dashboard</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.karyawan.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318] transition-all">
            <span>Data Karyawan</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.shifts.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40 transition-all">
            <span>Shift Kerja</span>
        </a>
    </li>
@endsection

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3.5">
                <div class="w-1.5 h-9 bg-[#B84318] rounded-full flex-shrink-0"></div>
                <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                    Profil Karyawan
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
                Informasi akun, jadwal kerja terkonfigurasi, dan riwayat presensi.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.karyawan.edit', $karyawan->id) }}" class="px-4 py-2 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-xs sm:text-sm font-semibold transition-all shadow-xs">
                Edit Profil
            </a>
            <a href="{{ route('admin.karyawan.index') }}" class="px-4 py-2 rounded-xl border border-[#EAE0D5] hover:bg-[#FAF4EE] text-xs sm:text-sm font-semibold text-[#7A6E65] transition-all">
                &larr; Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        <!-- Personal Card -->
        <div class="lg:col-span-5 bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs">
            <div class="flex items-center gap-4 mb-6 pb-5 border-b border-[#EAE0D5]">
                <div class="w-14 h-14 rounded-full bg-[#3B4B48] text-white flex items-center justify-center font-bold text-xl flex-shrink-0">
                    {{ strtoupper(substr($karyawan->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="font-serif-normal text-xl font-bold text-[#29211D]">{{ $karyawan->name }}</h2>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#FFEDD5] text-[#C2410C] mt-1">
                        {{ ucfirst($karyawan->role) }}
                    </span>
                </div>
            </div>

            <div class="space-y-3.5 text-xs sm:text-sm">
                <div class="flex justify-between items-center pb-2.5 border-b border-[#EAE0D5]/70">
                    <span class="text-[#7A6E65]">Email:</span>
                    <span class="font-mono-code font-medium text-[#29211D]">{{ $karyawan->email }}</span>
                </div>
                <div class="flex justify-between items-center pb-2.5 border-b border-[#EAE0D5]/70">
                    <span class="text-[#7A6E65]">Jabatan:</span>
                    <span class="font-semibold text-[#29211D]">{{ $karyawan->jabatan ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center pb-2.5 border-b border-[#EAE0D5]/70">
                    <span class="text-[#7A6E65]">Telepon:</span>
                    <span class="text-[#29211D]">{{ $karyawan->nomor_telepon ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center pb-2.5 border-b border-[#EAE0D5]/70">
                    <span class="text-[#7A6E65]">Status Akun:</span>
                    <span>
                        @if($karyawan->status === 'aktif')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-[#E8F5E9] text-[#1B5E20]">Aktif</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-[#FEE2E2] text-[#991B1B]">Nonaktif</span>
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-[#7A6E65]">Bergabung:</span>
                    <span class="text-[#29211D]">{{ $karyawan->tanggal_bergabung ? $karyawan->tanggal_bergabung->format('d M Y') : '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Shift & Recent Leaves -->
        <div class="lg:col-span-7 bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs space-y-6">
            <div>
                <h3 class="font-serif-italic text-lg sm:text-xl font-bold text-[#29211D] mb-3">
                    Jadwal Shift Kerja Aktif
                </h3>
                @if($karyawan->shift)
                    <div class="bg-[#F7EBE1] border border-[#EAE0D5]/80 rounded-xl p-4 sm:p-5">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="font-bold text-[#29211D] text-base">{{ $karyawan->shift->nama_shift }}</span>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-white text-[#B84318]">
                                Toleransi {{ $karyawan->shift->toleransi_menit }} Menit
                            </span>
                        </div>
                        <div class="font-mono-code text-lg font-bold text-[#B84318]">
                            {{ substr($karyawan->shift->jam_masuk, 0, 5) }} &ndash; {{ substr($karyawan->shift->jam_pulang, 0, 5) }} WIB
                        </div>
                        <p class="text-xs text-[#7A6E65] mt-2 mb-0">
                            {{ $karyawan->shift->keterangan ?? 'Jadwal kerja operasional harian.' }}
                        </p>
                    </div>
                @else
                    <div class="bg-[#FAF4EE] border border-dashed border-[#EAE0D5] rounded-xl p-6 text-center text-xs text-[#7A6E65]">
                        Karyawan ini belum diatur jadwal shift kerjanya.
                    </div>
                @endif
            </div>

            <div>
                <h3 class="font-serif-italic text-lg sm:text-xl font-bold text-[#29211D] mb-3">
                    Riwayat Pengajuan Izin Terbaru
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead>
                            <tr class="border-b border-[#EAE0D5] text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#7A6E65]">
                                <th class="py-2.5 px-3">Jenis</th>
                                <th class="py-2.5 px-3">Tanggal</th>
                                <th class="py-2.5 px-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAE0D5]/50">
                            @forelse($karyawan->pengajuanIzins as $izin)
                                <tr class="hover:bg-[#FAF4EE]/50">
                                    <td class="py-2.5 px-3 font-semibold capitalize">{{ $izin->jenis }}</td>
                                    <td class="py-2.5 px-3 text-[#7A6E65]">
                                        {{ $izin->tanggal_mulai->format('d M') }} - {{ $izin->tanggal_selesai->format('d M Y') }}
                                    </td>
                                    <td class="py-2.5 px-3">
                                        @if($izin->status === 'disetujui')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#E8F5E9] text-[#1B5E20]">Disetujui</span>
                                        @elseif($izin->status === 'ditolak')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#FEE2E2] text-[#991B1B]">Ditolak</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#FEF3C7] text-[#92400E]">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-4 text-center text-xs text-[#7A6E65]">
                                        Belum ada riwayat permohonan izin.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Presensi Terbaru Karyawan -->
    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-serif-italic text-lg sm:text-xl font-bold text-[#29211D]">
                    Riwayat Presensi Terbaru
                </h3>
                <p class="text-xs text-[#7A6E65]">10 catatan kehadiran terakhir karyawan ini.</p>
            </div>
            <a href="{{ route('admin.presensi.index', ['search' => $karyawan->name]) }}" class="text-xs font-semibold text-[#B84318] hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-[#EAE0D5] text-[11px] font-bold uppercase tracking-wider text-[#7A6E65]">
                        <th class="py-2.5 px-3">Tanggal</th>
                        <th class="py-2.5 px-3">Masuk</th>
                        <th class="py-2.5 px-3">Pulang</th>
                        <th class="py-2.5 px-3">Durasi</th>
                        <th class="py-2.5 px-3">Metode</th>
                        <th class="py-2.5 px-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAE0D5]/50">
                    @forelse($karyawan->presensis as $presensi)
                        <tr class="hover:bg-[#FAF4EE]/50">
                            <td class="py-2.5 px-3 font-semibold text-[#29211D]">{{ $presensi->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="py-2.5 px-3 font-mono-code">{{ $presensi->jam_masuk ? substr($presensi->jam_masuk, 0, 5) : '-' }}</td>
                            <td class="py-2.5 px-3 font-mono-code">{{ $presensi->jam_pulang ? substr($presensi->jam_pulang, 0, 5) : '-' }}</td>
                            <td class="py-2.5 px-3 font-mono-code text-xs text-[#7A6E65]">{{ $presensi->durasi_kerja }}</td>
                            <td class="py-2.5 px-3 capitalize text-xs text-[#7A6E65]">{{ str_replace('_', ' ', $presensi->metode_masuk ?? '-') }}</td>
                            <td class="py-2.5 px-3">
                                @include('partials.presensi-status-badge', ['presensi' => $presensi])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-5 text-center text-xs text-[#7A6E65]">
                                Belum ada catatan presensi untuk karyawan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
