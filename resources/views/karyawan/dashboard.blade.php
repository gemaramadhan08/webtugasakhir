@extends('layouts.app')

@section('title', 'Dashboard Karyawan')

@section('sidebar-menu')
    <li>
        <a href="{{ route('karyawan.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318] transition-all">
            <span>Dashboard</span>
        </a>
    </li>
    <li>
        <a href="{{ route('karyawan.izin.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40 transition-all">
            <span>Pengajuan Izin / Cuti</span>
        </a>
    </li>
@endsection

@section('content')
    <!-- Header with Terracotta Accent Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3.5">
                <div class="w-1.5 h-9 bg-[#16A34A] rounded-full flex-shrink-0"></div>
                <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                    Personal Overview
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
                Portal Karyawan &bull; Pencatatan presensi mandiri dan pengajuan izin / cuti.
            </p>
        </div>
        <div>
            <a href="{{ route('karyawan.presensi.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-xs sm:text-sm font-semibold transition-all shadow-xs hover:shadow-md">
                <span>Scan QR Presensi</span>
            </a>
        </div>
    </div>

    <!-- Today Attendance Banner -->
    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-5 sm:p-6 mb-8 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-1">
                <span class="text-xs font-bold uppercase tracking-wider text-[#7A6E65]">Status Presensi Hari Ini</span>
                @if($presensiHariIni)
                    @include('partials.presensi-status-badge', ['presensi' => $presensiHariIni])
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FAF4EE] text-[#7A6E65] border border-[#EAE0D5]">
                        Belum Absen
                    </span>
                @endif
            </div>
            <p class="text-sm text-[#29211D]">
                @if($presensiHariIni && $presensiHariIni->jam_pulang)
                    Anda telah menyelesaikan presensi hari ini (Masuk <strong class="font-mono-code">{{ substr($presensiHariIni->jam_masuk, 0, 5) }}</strong> &bull; Pulang <strong class="font-mono-code">{{ substr($presensiHariIni->jam_pulang, 0, 5) }}</strong>).
                @elseif($presensiHariIni && $presensiHariIni->jam_masuk)
                    Sudah Absen Masuk pukul <strong class="font-mono-code">{{ substr($presensiHariIni->jam_masuk, 0, 5) }} WIB</strong>. Jangan lupa scan QR saat pulang nanti.
                @else
                    Anda belum melakukan Absen Masuk hari ini ({{ now()->translatedFormat('d M Y') }}). Silakan scan QR di layar kantor.
                @endif
            </p>
        </div>
        <div class="flex items-center gap-3 flex-shrink-0">
            <a href="{{ route('karyawan.presensi.index') }}" class="px-4 py-2 rounded-xl bg-[#F7EBE1] hover:bg-[#FCECE2] border border-[#EAE0D5] text-xs font-semibold text-[#B84318] transition-all">
                @if($presensiHariIni && $presensiHariIni->jam_masuk && !$presensiHariIni->jam_pulang)
                    Scan Absen Pulang &rarr;
                @elseif(!$presensiHariIni)
                    Scan Absen Masuk &rarr;
                @else
                    Lihat Riwayat Presensi &rarr;
                @endif
            </a>
        </div>
    </div>

    <!-- 4 Warm Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 flex flex-col justify-between hover:-translate-y-0.5 transition-all shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#7A6E65]">Total Pengajuan</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#FCECE2] text-[#B84318]">Tercatat</span>
            </div>
            <div>
                <div class="font-serif-normal text-3xl font-bold text-[#29211D] leading-none mb-2">{{ $totalPengajuan }}</div>
                <div class="flex items-end gap-1 h-4">
                    <div class="w-2.5 h-2 bg-[#E2CEC0] rounded-xs"></div>
                    <div class="w-2.5 h-3 bg-[#E2CEC0] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                </div>
            </div>
        </div>

        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 flex flex-col justify-between hover:-translate-y-0.5 transition-all shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#7A6E65]">Izin Menunggu</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E]">Pending</span>
            </div>
            <div>
                <div class="font-serif-normal text-3xl font-bold text-[#29211D] leading-none mb-2">{{ $totalPending }}</div>
                <div class="flex items-end gap-1 h-4">
                    <div class="w-2.5 h-2.5 bg-[#E2CEC0] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-3 bg-[#D38E75] rounded-xs"></div>
                    <div class="w-2.5 h-2 bg-[#E2CEC0] rounded-xs"></div>
                    <div class="w-2.5 h-2 bg-[#E2CEC0] rounded-xs"></div>
                </div>
            </div>
        </div>

        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 flex flex-col justify-between hover:-translate-y-0.5 transition-all shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#7A6E65]">Izin Disetujui</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#DCFCE7] text-[#166534]">Approved</span>
            </div>
            <div>
                <div class="font-serif-normal text-3xl font-bold text-[#29211D] leading-none mb-2">{{ $totalDisetujui }}</div>
                <div class="flex items-end gap-1 h-4">
                    <div class="w-2.5 h-3.5 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-3 bg-[#D38E75] rounded-xs"></div>
                </div>
            </div>
        </div>

        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 flex flex-col justify-between hover:-translate-y-0.5 transition-all shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#7A6E65]">Jadwal Shift Anda</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#E2ECE5] text-[#1E5638]">Aktif</span>
            </div>
            <div>
                <div class="font-serif-normal text-lg sm:text-xl font-bold text-[#29211D] leading-none mb-2 pt-1 truncate">
                    {{ auth()->user()->shift ? auth()->user()->shift->nama_shift : 'Reguler' }}
                </div>
                <div class="flex items-end gap-1 h-4">
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- White Card Section: Personal Leave History -->
    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
            <div>
                <h2 class="font-serif-italic text-xl sm:text-2xl font-bold text-[#29211D]">Riwayat Pengajuan Terakhir</h2>
                <p class="text-xs sm:text-sm text-[#7A6E65]">Pantau pembaruan status persetujuan dari manajer Anda.</p>
            </div>
            <a href="{{ route('karyawan.izin.index') }}" class="text-xs font-semibold text-[#B84318] hover:text-[#9E3510] transition-colors">
                Semua Pengajuan &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-[#EAE0D5] text-[11px] font-bold uppercase tracking-wider text-[#7A6E65]">
                        <th class="py-3 px-3">Jenis</th>
                        <th class="py-3 px-3">Periode Tanggal</th>
                        <th class="py-3 px-3">Alasan</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Catatan Manajer</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAE0D5]/50 text-xs sm:text-sm">
                    @forelse($recentIzins as $izin)
                        <tr class="hover:bg-[#FAF4EE]/50 transition-colors">
                            <td class="py-3 px-3 font-semibold capitalize">{{ $izin->jenis }}</td>
                            <td class="py-3 px-3 text-[#7A6E65]">
                                {{ $izin->tanggal_mulai->format('d M') }} &ndash; {{ $izin->tanggal_selesai->format('d M Y') }}
                            </td>
                            <td class="py-3 px-3 text-[#29211D] max-w-xs truncate">{{ $izin->alasan }}</td>
                            <td class="py-3 px-3">
                                @if($izin->status === 'disetujui')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E8F5E9] text-[#1B5E20]">Disetujui</span>
                                @elseif($izin->status === 'ditolak')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FEE2E2] text-[#991B1B]">Ditolak</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FEF3C7] text-[#92400E]">Pending Review</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-xs text-[#7A6E65]">
                                {{ $izin->catatan_manajer ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-[#7A6E65]">
                                Belum ada pengajuan izin. Klik menu <strong>Pengajuan Izin / Cuti</strong> untuk membuat baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
