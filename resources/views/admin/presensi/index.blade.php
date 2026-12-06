@extends('layouts.app')

@section('title', 'Monitoring Presensi - Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3.5">
                <div class="w-1.5 h-9 bg-[#B84318] rounded-full flex-shrink-0"></div>
                <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                    Monitoring Presensi
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
                Pantau kehadiran harian seluruh karyawan, keterlambatan, dan rekapitulasi jam kerja.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.presensi.kiosk') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-xs sm:text-sm font-semibold transition-all shadow-xs">
                <span>Buka Kiosk QR</span>
            </a>
            <a href="{{ route('admin.presensi.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#29211D] hover:bg-black text-white text-xs sm:text-sm font-semibold transition-all shadow-xs">
                <span>+ Input Manual</span>
            </a>
            <a href="{{ route('admin.presensi.print', ['bulan' => request('bulan', now()->format('Y-m'))]) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-[#EAE0D5] bg-white hover:bg-[#FAF4EE] text-[#29211D] text-xs sm:text-sm font-semibold transition-all shadow-xs">
                <span>Cetak / PDF</span>
            </a>
            <a href="{{ route('admin.presensi.export', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-[#EAE0D5] bg-white hover:bg-[#FAF4EE] text-[#29211D] text-xs sm:text-sm font-semibold transition-all shadow-xs">
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- 4 Stat Cards Hari Ini -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-[#7A6E65]">Hadir Hari Ini</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#FCECE2] text-[#B84318]">Live</span>
            </div>
            <div class="font-serif-normal text-3xl font-bold text-[#29211D]">
                {{ $hadirHariIni }} <span class="text-sm font-normal text-[#7A6E65]">/ {{ $totalKaryawanAktif }}</span>
            </div>
        </div>

        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-[#7A6E65]">Tepat Waktu</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#DCFCE7] text-[#166534]">On Time</span>
            </div>
            <div class="font-serif-normal text-3xl font-bold text-[#166534]">{{ $tepatWaktuHariIni }}</div>
        </div>

        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-[#7A6E65]">Terlambat</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E]">Late</span>
            </div>
            <div class="font-serif-normal text-3xl font-bold text-[#92400E]">{{ $terlambatHariIni }}</div>
        </div>

        <div class="bg-[#F7EBE1] border border-[#EAE0D5]/70 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-[#7A6E65]">Belum Absen</span>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-white text-[#7A6E65]">Hari Ini</span>
            </div>
            <div class="font-serif-normal text-3xl font-bold text-[#29211D]">{{ $belumAbsenHariIni }}</div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-4 sm:p-5 mb-6 shadow-xs">
        <form method="GET" action="{{ route('admin.presensi.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <div class="lg:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama karyawan atau jabatan..."
                    class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2 text-xs sm:text-sm text-[#29211D] placeholder-[#A3968B] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
            </div>
            <div class="lg:col-span-3">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" title="Filter tanggal spesifik"
                    class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-3 py-2 text-xs sm:text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
            </div>
            <div class="lg:col-span-2">
                <select name="status" class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-3 py-2 text-xs sm:text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                    <option value="">Semua Status</option>
                    <option value="tepat_waktu" {{ request('status') === 'tepat_waktu' ? 'selected' : '' }}>Tepat Waktu</option>
                    <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="izin" {{ request('status') === 'izin' ? 'selected' : '' }}>Izin / Cuti</option>
                    <option value="alpha" {{ request('status') === 'alpha' ? 'selected' : '' }}>Alpha</option>
                </select>
            </div>
            <div class="lg:col-span-3 flex gap-2">
                <button type="submit" class="flex-1 bg-[#B84318] hover:bg-[#9E3510] text-white text-xs font-semibold py-2 px-3 rounded-xl transition-all cursor-pointer">
                    Terapkan Filter
                </button>
                <a href="{{ route('admin.presensi.index') }}" class="px-3 py-2 rounded-xl border border-[#EAE0D5] hover:bg-[#FAF4EE] text-xs font-semibold text-[#7A6E65] transition-all">
                    Reset
                </a>
            </div>
        </form>
    </div>

    @include('partials.presensi-monitoring-table', ['presensis' => $presensis, 'allowDelete' => true])
@endsection
