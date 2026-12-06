@extends('layouts.app')

@section('title', 'Input Presensi Manual - Admin')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-3.5">
            <div class="w-1.5 h-9 bg-[#B84318] rounded-full flex-shrink-0"></div>
            <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                Input Presensi Manual
            </h1>
        </div>
        <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
            Catat kehadiran, keterlambatan, izin, atau alpha karyawan secara langsung oleh Administrator.
        </p>
    </div>

    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-8 w-full shadow-xs">
        <form action="{{ route('admin.presensi.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="user_id" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Karyawan <span class="text-[#B84318]">*</span>
                    </label>
                    <select name="user_id" id="user_id" required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach($karyawans as $k)
                            <option value="{{ $k->id }}" {{ old('user_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->name }} ({{ $k->jabatan ?? 'Karyawan' }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Tanggal Presensi <span class="text-[#B84318]">*</span>
                    </label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                    @error('tanggal')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="jam_masuk" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Jam Masuk
                    </label>
                    <input type="time" name="jam_masuk" id="jam_masuk" value="{{ old('jam_masuk', '08:00') }}"
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                </div>

                <div>
                    <label for="jam_pulang" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Jam Pulang
                    </label>
                    <input type="time" name="jam_pulang" id="jam_pulang" value="{{ old('jam_pulang') }}"
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Status <span class="text-[#B84318]">*</span>
                    </label>
                    <select name="status" id="status" required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                        <option value="tepat_waktu" {{ old('status') === 'tepat_waktu' ? 'selected' : '' }}>Tepat Waktu</option>
                        <option value="terlambat" {{ old('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="izin" {{ old('status') === 'izin' ? 'selected' : '' }}>Izin / Cuti</option>
                        <option value="alpha" {{ old('status') === 'alpha' ? 'selected' : '' }}>Alpha</option>
                    </select>
                </div>

                <div>
                    <label for="terlambat_menit" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Telat (Menit)
                    </label>
                    <input type="number" name="terlambat_menit" id="terlambat_menit" min="0" max="600" value="{{ old('terlambat_menit', 0) }}" required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                </div>
            </div>

            <div>
                <label for="catatan" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                    Catatan / Keterangan
                </label>
                <textarea name="catatan" id="catatan" rows="3" placeholder="Contoh: Input manual karena dinas luar kota..."
                    class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">{{ old('catatan') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-[#EAE0D5]">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-sm font-semibold transition-all shadow-xs cursor-pointer">
                    Simpan Presensi
                </button>
                <a href="{{ route('admin.presensi.index') }}" class="px-5 py-2.5 rounded-xl border border-[#EAE0D5] hover:bg-[#FAF4EE] text-sm font-semibold text-[#7A6E65] transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
