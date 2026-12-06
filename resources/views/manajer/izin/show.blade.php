@extends('layouts.app')

@section('title', 'Review Permohonan Izin - Manajer')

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
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3.5">
                <div class="w-1.5 h-9 bg-[#D97706] rounded-full flex-shrink-0"></div>
                <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                    Review Permohonan Izin
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
                Tinjau rincian pengajuan dan tentukan keputusan persetujuan.
            </p>
        </div>
        <div>
            <a href="{{ route('manajer.izin.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#ECE3D9] text-[#7A6E65] hover:text-[#29211D] hover:border-[#D1C7BD] text-xs sm:text-sm font-semibold transition-all shadow-xs">
                <span>&larr; Kembali ke Daftar</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        <!-- Rincian Karyawan & Permohonan -->
        <div class="lg:col-span-7">
            <div class="bg-white border border-[#ECE3D9] rounded-2xl p-5 sm:p-6 shadow-xs h-full flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-5 mb-5 border-b border-[#ECE3D9] flex-wrap gap-3">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-full bg-[#EAE0D5] text-[#29211D] font-bold text-base flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($izin->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h2 class="font-serif-italic text-xl sm:text-2xl font-bold text-[#29211D]">
                                    {{ $izin->user->name }}
                                </h2>
                                <p class="text-xs text-[#7A6E65]">
                                    {{ $izin->user->jabatan ?? 'Karyawan' }} &bull; {{ $izin->user->email }}
                                </p>
                            </div>
                        </div>
                        <div>
                            @if($izin->status === 'disetujui')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#DCFCE7] text-[#166534]">
                                    Disetujui
                                </span>
                            @elseif($izin->status === 'ditolak')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#FEE2E2] text-[#991B1B]">
                                    Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#FEF3C7] text-[#92400E]">
                                    Menunggu Keputusan
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-4 text-xs sm:text-sm">
                        <div class="flex justify-between items-center py-2 border-b border-[#F3E7DC]/60">
                            <span class="text-[#7A6E65]">Jenis Permohonan:</span>
                            <span class="font-bold uppercase tracking-wider text-[#B84318] bg-[#F3E7DC]/50 px-2.5 py-1 rounded-md text-xs">
                                {{ $izin->jenis }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-[#F3E7DC]/60">
                            <span class="text-[#7A6E65]">Periode Izin:</span>
                            <span class="font-semibold text-[#29211D]">
                                {{ $izin->tanggal_mulai->format('d M Y') }} s/d {{ $izin->tanggal_selesai->format('d M Y') }}
                                <span class="text-xs text-[#A89F91] font-normal">({{ $izin->tanggal_mulai->diffInDays($izin->tanggal_selesai) + 1 }} hari)</span>
                            </span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-[#F3E7DC]/60">
                            <span class="text-[#7A6E65]">Tanggal Diajukan:</span>
                            <span class="text-[#29211D]">{{ $izin->created_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="py-2 border-b border-[#F3E7DC]/60">
                            <div class="text-[#7A6E65] mb-1.5">Alasan dari Karyawan:</div>
                            <div class="p-3.5 rounded-xl bg-[#FAF4EE] border border-[#ECE3D9] text-[#29211D] italic leading-relaxed">
                                "{{ $izin->alasan }}"
                            </div>
                        </div>
                        @if($izin->approver)
                            <div class="flex justify-between items-center py-2">
                                <span class="text-[#7A6E65]">Diproses Oleh:</span>
                                <span class="font-semibold text-[#29211D]">{{ $izin->approver->name }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Keputusan Manajer -->
        <div class="lg:col-span-5">
            <div class="bg-white border border-[#ECE3D9] rounded-2xl p-5 sm:p-6 shadow-xs h-full flex flex-col justify-between">
                <div>
                    <h3 class="font-serif-italic text-xl font-bold text-[#29211D] mb-1">
                        Keputusan Manajer
                    </h3>
                    <p class="text-xs text-[#7A6E65] mb-5">
                        Tentukan status persetujuan untuk pengajuan ini.
                    </p>

                    <form action="{{ route('manajer.izin.status', $izin->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="catatan_manajer" class="block text-xs font-bold uppercase tracking-wider text-[#7A6E65] mb-1.5">
                                Catatan / Feedback Manajer
                            </label>
                            <textarea name="catatan_manajer" id="catatan_manajer" rows="4" class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl p-3 text-xs sm:text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all placeholder-[#A89F91]" placeholder="Contoh: Disetujui, pekerjaan didelegasikan kepada tim.">{{ old('catatan_manajer', $izin->catatan_manajer) }}</textarea>
                            @error('catatan_manajer')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2 pt-2">
                            <button type="submit" name="status" value="disetujui" class="w-full bg-[#16A34A] hover:bg-[#15803D] text-white py-3 px-4 rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-xs hover:shadow-md cursor-pointer flex items-center justify-center gap-1.5">
                                <span>&#10003; Setujui Permohonan Izin</span>
                            </button>
                            <button type="submit" name="status" value="ditolak" class="w-full bg-[#FEE2E2] hover:bg-[#FECACA] border border-[#FECACA] text-[#991B1B] py-2.5 px-4 rounded-xl text-xs sm:text-sm font-semibold transition-all cursor-pointer flex items-center justify-center gap-1.5">
                                <span>&#10005; Tolak Permohonan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
