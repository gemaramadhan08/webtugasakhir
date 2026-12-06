@extends('layouts.app')

@section('title', 'Dashboard Administrator')

@section('sidebar-menu')
    <li>
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318] transition-all">
            <span>Dashboard</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.karyawan.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40 transition-all">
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
    <!-- Header with Terracotta Accent Bar -->
    <div class="mb-8">
        <div class="flex items-center gap-3.5">
            <div class="w-1.5 h-9 bg-[#B84318] rounded-full flex-shrink-0"></div>
            <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                Workspace Overview
            </h1>
        </div>
        <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
            Panel Administrator &bull; Pengelolaan master data karyawan, shift kerja, dan monitoring presensi.
        </p>
    </div>

    <!-- 4 Warm Stat Cards (Responsive Grid) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 flex flex-col justify-between hover:-translate-y-0.5 transition-all shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#7A6E65]">Total Karyawan</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#FCECE2] text-[#B84318]">Aktif</span>
            </div>
            <div>
                <div class="font-serif-normal text-3xl font-bold text-[#29211D] leading-none mb-2">{{ $totalKaryawan }}</div>
                <div class="flex items-end gap-1 h-4">
                    <div class="w-2.5 h-2 bg-[#E2CEC0] rounded-xs"></div>
                    <div class="w-2.5 h-3 bg-[#E2CEC0] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-3.5 bg-[#D38E75] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                </div>
            </div>
        </div>

        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 flex flex-col justify-between hover:-translate-y-0.5 transition-all shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#7A6E65]">Jadwal Shift</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#FCECE2] text-[#B84318]">Tersedia</span>
            </div>
            <div>
                <div class="font-serif-normal text-3xl font-bold text-[#29211D] leading-none mb-2">{{ $totalShift }}</div>
                <div class="flex items-end gap-1 h-4">
                    <div class="w-2.5 h-2.5 bg-[#E2CEC0] rounded-xs"></div>
                    <div class="w-2.5 h-3.5 bg-[#D38E75] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-2 bg-[#E2CEC0] rounded-xs"></div>
                    <div class="w-2.5 h-3 bg-[#D38E75] rounded-xs"></div>
                </div>
            </div>
        </div>

        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 flex flex-col justify-between hover:-translate-y-0.5 transition-all shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#7A6E65]">Izin / Cuti Pending</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E]">Menunggu</span>
            </div>
            <div>
                <div class="font-serif-normal text-3xl font-bold text-[#29211D] leading-none mb-2">{{ $totalPendingIzin }}</div>
                <div class="flex items-end gap-1 h-4">
                    <div class="w-2.5 h-1.5 bg-[#E2CEC0] rounded-xs"></div>
                    <div class="w-2.5 h-2.5 bg-[#D38E75] rounded-xs"></div>
                    <div class="w-2.5 h-4 bg-[#B84318] rounded-xs"></div>
                    <div class="w-2.5 h-3 bg-[#D38E75] rounded-xs"></div>
                    <div class="w-2.5 h-2 bg-[#E2CEC0] rounded-xs"></div>
                </div>
            </div>
        </div>

        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 flex flex-col justify-between hover:-translate-y-0.5 transition-all shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#7A6E65]">Hadir Hari Ini</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#DCFCE7] text-[#166534]">Presensi</span>
            </div>
            <div>
                <div class="font-serif-normal text-3xl font-bold text-[#29211D] leading-none mb-2">{{ $hadirHariIni }} Orang</div>
                <div class="flex items-center justify-between pt-1">
                    <a href="{{ route('admin.presensi.kiosk') }}" class="text-xs font-semibold text-[#B84318] hover:underline">
                        Buka Kiosk QR &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- White Card Section: Recent Activity Table -->
    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
            <div>
                <h2 class="font-serif-italic text-xl sm:text-2xl font-bold text-[#29211D]">Permohonan Izin / Cuti Terbaru</h2>
                <p class="text-xs sm:text-sm text-[#7A6E65]">Monitoring pengajuan izin & cuti dari personil perusahaan.</p>
            </div>
            <a href="{{ route('admin.karyawan.index') }}" class="text-xs font-semibold text-[#B84318] hover:text-[#9E3510] transition-colors">
                Kelola Karyawan &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-[#EAE0D5] text-[11px] font-bold uppercase tracking-wider text-[#7A6E65]">
                        <th class="py-3 px-3">Nama Karyawan</th>
                        <th class="py-3 px-3">Jenis</th>
                        <th class="py-3 px-3">Periode Tanggal</th>
                        <th class="py-3 px-3">Alasan</th>
                        <th class="py-3 px-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAE0D5]/50 text-xs sm:text-sm">
                    @forelse($recentIzins as $izin)
                        <tr class="hover:bg-[#FAF4EE]/50 transition-colors">
                            <td class="py-3 px-3 font-semibold text-[#29211D]">{{ $izin->user->name }}</td>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-[#7A6E65]">
                                Belum ada pengajuan izin masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
