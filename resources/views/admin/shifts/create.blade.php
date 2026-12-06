@extends('layouts.app')

@section('title', 'Tambah Shift Kerja - Admin')

@section('sidebar-menu')
    <li>
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40 transition-all">
            <span>Dashboard</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.karyawan.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40 transition-all">
            <span>Data Karyawan</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.shifts.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318] transition-all">
            <span>Shift Kerja</span>
        </a>
    </li>
@endsection

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-3.5">
            <div class="w-1.5 h-9 bg-[#B84318] rounded-full flex-shrink-0"></div>
            <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                Tambah Shift Baru
            </h1>
        </div>
        <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
            Tentukan aturan jam operasional presensi untuk jadwal kerja baru.
        </p>
    </div>

    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-8 w-full shadow-xs">
        <form action="{{ route('admin.shifts.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="nama_shift" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                    Nama Shift Kerja <span class="text-[#B84318]">*</span>
                </label>
                <input
                    type="text"
                    name="nama_shift"
                    id="nama_shift"
                    value="{{ old('nama_shift') }}"
                    placeholder="Contoh: Shift Pagi, Shift Reguler"
                    required
                    class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                >
                @error('nama_shift')
                    <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="jam_masuk" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Jam Masuk <span class="text-[#B84318]">*</span>
                    </label>
                    <input
                        type="time"
                        name="jam_masuk"
                        id="jam_masuk"
                        value="{{ old('jam_masuk', '08:00') }}"
                        required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                    @error('jam_masuk')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jam_pulang" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Jam Pulang <span class="text-[#B84318]">*</span>
                    </label>
                    <input
                        type="time"
                        name="jam_pulang"
                        id="jam_pulang"
                        value="{{ old('jam_pulang', '17:00') }}"
                        required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                    @error('jam_pulang')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="toleransi_menit" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Toleransi (Menit) <span class="text-[#B84318]">*</span>
                    </label>
                    <input
                        type="number"
                        name="toleransi_menit"
                        id="toleransi_menit"
                        value="{{ old('toleransi_menit', 15) }}"
                        min="0"
                        max="120"
                        required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                    @error('toleransi_menit')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="keterangan" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                    Keterangan Shift (Opsional)
                </label>
                <textarea
                    name="keterangan"
                    id="keterangan"
                    rows="3"
                    placeholder="Catatan divisi atau personil yang menggunakan shift ini..."
                    class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                >{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-3">
                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-sm font-semibold transition-all shadow-xs cursor-pointer"
                >
                    Simpan Shift
                </button>
                <a
                    href="{{ route('admin.shifts.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-[#EAE0D5] hover:bg-[#FAF4EE] text-sm font-semibold text-[#7A6E65] transition-all"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
