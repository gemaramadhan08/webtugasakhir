@extends('layouts.app')

@section('title', 'Edit Data Karyawan - Admin')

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
    <div class="mb-8">
        <div class="flex items-center gap-3.5">
            <div class="w-1.5 h-9 bg-[#B84318] rounded-full flex-shrink-0"></div>
            <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                Edit Karyawan
            </h1>
        </div>
        <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
            Perbarui data profil, shift kerja, atau status akun: <strong>{{ $karyawan->name }}</strong>
        </p>
    </div>

    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-8 w-full shadow-xs">
        <form action="{{ route('admin.karyawan.update', $karyawan->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Nama Lengkap <span class="text-[#B84318]">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $karyawan->name) }}"
                        required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                    @error('name')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Alamat Email <span class="text-[#B84318]">*</span>
                    </label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email', $karyawan->email) }}"
                        required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                    @error('email')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Kata Sandi (Kosongkan jika tetap)
                    </label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Biarkan kosong jika tidak diubah"
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                    @error('password')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="role" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Role Hak Akses <span class="text-[#B84318]">*</span>
                    </label>
                    <select
                        name="role"
                        id="role"
                        required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                        <option value="karyawan" {{ old('role', $karyawan->role) == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                        <option value="manajer" {{ old('role', $karyawan->role) == 'manajer' ? 'selected' : '' }}>Manajer</option>
                        <option value="admin" {{ old('role', $karyawan->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jabatan" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Jabatan / Posisi
                    </label>
                    <input
                        type="text"
                        name="jabatan"
                        id="jabatan"
                        value="{{ old('jabatan', $karyawan->jabatan) }}"
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                    @error('jabatan')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nomor_telepon" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Nomor Telepon / WhatsApp
                    </label>
                    <input
                        type="text"
                        name="nomor_telepon"
                        id="nomor_telepon"
                        value="{{ old('nomor_telepon', $karyawan->nomor_telepon) }}"
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                    @error('nomor_telepon')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="shift_id" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Jadwal Shift Kerja
                    </label>
                    <select
                        name="shift_id"
                        id="shift_id"
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                        <option value="">-- Pilih Shift --</option>
                        @foreach($shifts as $shift)
                            <option value="{{ $shift->id }}" {{ old('shift_id', $karyawan->shift_id) == $shift->id ? 'selected' : '' }}>
                                {{ $shift->nama_shift }}
                            </option>
                        @endforeach
                    </select>
                    @error('shift_id')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Status Akun <span class="text-[#B84318]">*</span>
                    </label>
                    <select
                        name="status"
                        id="status"
                        required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                        <option value="aktif" {{ old('status', $karyawan->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $karyawan->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_bergabung" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Tanggal Bergabung
                    </label>
                    <input
                        type="date"
                        name="tanggal_bergabung"
                        id="tanggal_bergabung"
                        value="{{ old('tanggal_bergabung', optional($karyawan->tanggal_bergabung)->format('Y-m-d')) }}"
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                    @error('tanggal_bergabung')
                        <p class="text-xs text-[#DC2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-3">
                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-sm font-semibold transition-all shadow-xs cursor-pointer"
                >
                    Simpan Perubahan
                </button>
                <a
                    href="{{ route('admin.karyawan.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-[#EAE0D5] hover:bg-[#FAF4EE] text-sm font-semibold text-[#7A6E65] transition-all"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
