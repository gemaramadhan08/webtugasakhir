@extends('layouts.app')

@section('title', 'Persetujuan Izin & Cuti - Manajer')

@section('sidebar-menu')
    <li>
        <a href="{{ route('manajer.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40 transition-all">
            <span>Dashboard</span>
        </a>
    </li>
    <li>
        <a href="{{ route('manajer.izin.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318] transition-all">
            <span>Persetujuan Izin</span>
        </a>
    </li>
@endsection

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-3.5">
            <div class="w-1.5 h-9 bg-[#D97706] rounded-full flex-shrink-0"></div>
            <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                Persetujuan Izin & Cuti
            </h1>
        </div>
        <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
            Verifikasi dan berikan keputusan atas permohonan izin atau cuti anggota tim Anda.
        </p>
    </div>

    <!-- 3 Mini Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-[#FEF3C7] border border-[#FDE68A] rounded-2xl p-5 transition-transform hover:-translate-y-0.5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#92400E]">Menunggu Review</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#FDE68A] text-[#92400E]">
                    Pending
                </span>
            </div>
            <div class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#92400E] mb-1">
                {{ $countPending }}
            </div>
            <p class="text-[11px] text-[#B45309]">Permohonan memerlukan tindakan Anda</p>
        </div>

        <div class="bg-[#DCFCE7] border border-[#BBF7D0] rounded-2xl p-5 transition-transform hover:-translate-y-0.5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#166534]">Telah Disetujui</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#BBF7D0] text-[#166534]">
                    Approved
                </span>
            </div>
            <div class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#166534] mb-1">
                {{ $countApproved }}
            </div>
            <p class="text-[11px] text-[#15803D]">Permohonan resmi terverifikasi</p>
        </div>

        <div class="bg-[#FEE2E2] border border-[#FECACA] rounded-2xl p-5 transition-transform hover:-translate-y-0.5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#991B1B]">Ditolak</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#FECACA] text-[#991B1B]">
                    Rejected
                </span>
            </div>
            <div class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#991B1B] mb-1">
                {{ $countRejected }}
            </div>
            <p class="text-[11px] text-[#B91C1C]">Permohonan tidak dapat disetujui</p>
        </div>
    </div>

    <!-- Table of Submissions -->
    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="font-serif-italic text-xl sm:text-2xl font-bold text-[#29211D]">
                    Daftar Pengajuan Anggota Tim
                </h2>
                <p class="text-xs sm:text-sm text-[#7A6E65]">
                    Kelola dan pantau seluruh permohonan staf divisi.
                </p>
            </div>
            <div>
                <form method="GET" action="{{ route('manajer.izin.index') }}" class="flex items-center gap-2">
                    <select name="status" onchange="this.form.submit()" class="bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-3 py-2 text-xs sm:text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto -mx-5 sm:mx-0">
            <div class="inline-block min-w-full align-middle">
                <table class="min-w-full divide-y divide-[#ECE3D9]">
                    <thead>
                        <tr class="text-left text-[11px] font-bold uppercase tracking-wider text-[#A89F91] border-b border-[#ECE3D9]">
                            <th class="py-3 px-4">Karyawan</th>
                            <th class="py-3 px-4">Jenis Permohonan</th>
                            <th class="py-3 px-4">Rentang Waktu</th>
                            <th class="py-3 px-4">Alasan</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3E7DC]/60 text-xs sm:text-sm">
                        @forelse($izins as $izin)
                            <tr class="hover:bg-[#FAF4EE]/50 transition-colors">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-[#EAE0D5] text-[#29211D] font-bold text-xs flex items-center justify-center flex-shrink-0">
                                            {{ strtoupper(substr($izin->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-[#29211D]">
                                                {{ $izin->user->name }}
                                            </div>
                                            <div class="text-[11px] text-[#A89F91]">
                                                {{ $izin->user->jabatan ?? 'Karyawan' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="capitalize font-semibold text-[#29211D]">
                                        {{ $izin->jenis }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-medium text-[#29211D]">
                                        {{ $izin->tanggal_mulai->format('d M Y') }} &ndash; {{ $izin->tanggal_selesai->format('d M Y') }}
                                    </div>
                                    <div class="text-[11px] text-[#A89F91]">
                                        {{ $izin->tanggal_mulai->diffInDays($izin->tanggal_selesai) + 1 }} hari kerja
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-[#7A6E65] max-w-xs truncate">
                                    {{ $izin->alasan }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if($izin->status === 'disetujui')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#DCFCE7] text-[#166534]">
                                            Disetujui
                                        </span>
                                    @elseif($izin->status === 'ditolak')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FEE2E2] text-[#991B1B]">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FEF3C7] text-[#92400E]">
                                            Pending Review
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                    <a href="{{ route('manajer.izin.show', $izin->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#B84318] hover:bg-[#9E3510] text-white text-xs font-semibold transition-all shadow-xs">
                                        Review
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-xs sm:text-sm text-[#A89F91]">
                                    Belum ada permohonan izin dari anggota tim.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($izins->hasPages())
            <div class="mt-6 pt-4 border-t border-[#ECE3D9]">
                {{ $izins->links() }}
            </div>
        @endif
    </div>
@endsection
