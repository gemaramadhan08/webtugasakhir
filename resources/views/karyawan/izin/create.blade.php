@extends('layouts.app')

@section('title', 'Form Pengajuan Izin / Cuti - Karyawan')

@section('sidebar-menu')
    <li>
        <a href="{{ route('karyawan.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40 transition-all">
            <span>Dashboard</span>
        </a>
    </li>
    <li>
        <a href="{{ route('karyawan.izin.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318] transition-all">
            <span>Pengajuan Izin / Cuti</span>
        </a>
    </li>
@endsection

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-3.5">
            <div class="w-1.5 h-9 bg-[#16A34A] rounded-full flex-shrink-0"></div>
            <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                Formulir Pengajuan
            </h1>
        </div>
        <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
            Kirimkan permohonan izin, istirahat sakit, atau cuti tahunan kepada manajer.
        </p>
    </div>

    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-8 w-full shadow-xs">
        <form action="{{ route('karyawan.izin.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="jenis" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                    Jenis Permohonan <span class="text-[#B84318]">*</span>
                </label>
                <select
                    name="jenis"
                    id="jenis"
                    required
                    class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                >
                    <option value="">-- Pilih Jenis --</option>
                    <option value="izin" {{ old('jenis') == 'izin' ? 'selected' : '' }}>Izin Tidak Masuk</option>
                    <option value="sakit" {{ old('jenis') == 'sakit' ? 'selected' : '' }}>Sakit / Istirahat Medis</option>
                    <option value="cuti" {{ old('jenis') == 'cuti' ? 'selected' : '' }}>Cuti Tahunan</option>
                </select>
                @error('jenis')
                    <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_mulai" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Tanggal Mulai <span class="text-[#B84318]">*</span>
                    </label>
                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggal_mulai"
                        value="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                        required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                    @error('tanggal_mulai')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_selesai" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Tanggal Selesai <span class="text-[#B84318]">*</span>
                    </label>
                    <input
                        type="date"
                        name="tanggal_selesai"
                        id="tanggal_selesai"
                        value="{{ old('tanggal_selesai', date('Y-m-d')) }}"
                        required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                    @error('tanggal_selesai')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="alasan" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                    Alasan Permohonan <span class="text-[#B84318]">*</span>
                </label>
                <textarea
                    name="alasan"
                    id="alasan"
                    rows="4"
                    placeholder="Tuliskan keterangan keperluan atau kondisi medis secara jelas..."
                    required
                    class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                >{{ old('alasan') }}</textarea>
                @error('alasan')
                    <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-3">
                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-sm font-semibold transition-all shadow-xs cursor-pointer"
                >
                    Kirim Pengajuan
                </button>
                <a
                    href="{{ route('karyawan.izin.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-[#EAE0D5] hover:bg-[#FAF4EE] text-sm font-semibold text-[#7A6E65] transition-all"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
