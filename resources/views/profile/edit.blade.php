@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-3.5">
            <div class="w-1.5 h-9 bg-[#B84318] rounded-full flex-shrink-0"></div>
            <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                Profil &amp; Keamanan Akun
            </h1>
        </div>
        <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
            Perbarui informasi pribadi serta kata sandi akun Anda secara mandiri.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Informasi Profil Pribadi -->
        <div class="lg:col-span-6 bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs">
            <div class="flex items-center gap-4 pb-5 mb-6 border-b border-[#EAE0D5]">
                <div class="w-14 h-14 rounded-full bg-[#3B4B48] text-white font-bold text-xl flex items-center justify-center flex-shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="font-serif-italic text-xl font-bold text-[#29211D]">{{ $user->name }}</h2>
                    <div class="text-xs text-[#7A6E65]">
                        {{ $user->jabatan ?? ucfirst($user->role) }} &bull;
                        <span class="capitalize font-semibold text-[#B84318]">{{ $user->role }}</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Nama Lengkap <span class="text-[#B84318]">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#7A6E65] uppercase tracking-wider mb-1.5">
                        Alamat Email (Terdaftar)
                    </label>
                    <input type="text" value="{{ $user->email }}" disabled
                        class="w-full bg-[#F3ECE4] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#7A6E65] cursor-not-allowed">
                </div>

                <div>
                    <label for="nomor_telepon" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Nomor Telepon / WhatsApp
                    </label>
                    <input type="text" name="nomor_telepon" id="nomor_telepon" value="{{ old('nomor_telepon', $user->nomor_telepon) }}"
                        placeholder="Contoh: 081234567890"
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                    @error('nomor_telepon')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                @if($user->shift)
                    <div class="p-3.5 rounded-xl bg-[#FAF4EE] border border-[#EAE0D5] text-xs">
                        <span class="text-[#7A6E65]">Jadwal Shift Aktif:</span>
                        <strong class="text-[#29211D] ml-1">{{ $user->shift->nama_shift }}</strong>
                        ({{ substr($user->shift->jam_masuk, 0, 5) }} - {{ substr($user->shift->jam_pulang, 0, 5) }} WIB)
                    </div>
                @endif

                <div class="pt-2">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-xs sm:text-sm font-semibold transition-all shadow-xs cursor-pointer">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>

        <!-- Ganti Kata Sandi -->
        <div class="lg:col-span-6 bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs">
            <h2 class="font-serif-italic text-xl font-bold text-[#29211D] mb-1">Ubah Kata Sandi</h2>
            <p class="text-xs text-[#7A6E65] mb-6">Gunakan minimal 6 karakter kata sandi baru untuk keamanan akun Anda.</p>

            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Kata Sandi Saat Ini <span class="text-[#B84318]">*</span>
                    </label>
                    <input type="password" name="current_password" id="current_password" required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                    @error('current_password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Kata Sandi Baru <span class="text-[#B84318]">*</span>
                    </label>
                    <input type="password" name="password" id="password" required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Konfirmasi Kata Sandi Baru <span class="text-[#B84318]">*</span>
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                </div>

                <div class="pt-2">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#29211D] hover:bg-black text-white text-xs sm:text-sm font-semibold transition-all shadow-xs cursor-pointer">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
