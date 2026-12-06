<!DOCTYPE html>
<html lang="id" class="h-full bg-[#FAF4EE]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Presensi Karyawan</title>

    <!-- Google Fonts: Playfair Display, Source Sans 3, Fira Code -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Vite Build) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Source Sans 3', sans-serif;
            color: #29211D;
        }
        .font-serif-italic {
            font-family: 'Playfair Display', serif;
            font-style: italic;
        }
        .font-mono-code {
            font-family: 'Fira Code', monospace;
        }
    </style>
</head>
<body class="min-h-full flex items-center justify-center p-4 sm:p-6 lg:p-8 bg-[#FAF4EE]">
    <div class="w-full max-w-md space-y-6">
        <!-- Brand Header -->
        <div class="text-center space-y-2">
            <span class="inline-block text-[11px] font-bold tracking-widest uppercase text-[#B84318]">
                Sistem Presensi Karyawan
            </span>
            <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] tracking-tight">
                Workspace Portal
            </h1>
            <p class="text-sm text-[#7A6E65]">
                Silakan masuk menggunakan kredensial akun terdaftar
            </p>
        </div>

        <!-- Login Card -->
        <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-8 shadow-xs">
            @if($errors->any())
                <div class="mb-5 p-3 rounded-xl bg-[#FEF2F2] border border-[#FECACA] text-xs font-medium text-[#991B1B] flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#DC2626] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Alamat Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@perusahaan.com"
                        required
                        autofocus
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] placeholder-[#A3968B] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-[#29211D] uppercase tracking-wider mb-1.5">
                        Kata Sandi
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        required
                        class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm text-[#29211D] placeholder-[#A3968B] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                    >
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-[#7A6E65]">
                        <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded text-[#B84318] focus:ring-[#B84318] border-[#EAE0D5] bg-[#FAF4EE]">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#B84318] hover:bg-[#9E3510] text-white font-semibold py-3 px-4 rounded-xl text-sm transition-all shadow-xs hover:shadow-md cursor-pointer"
                >
                    Masuk ke Workspace
                </button>
            </form>

            <!-- Test Accounts Quick Fill -->
            <div class="mt-6 pt-5 border-t border-[#EAE0D5] space-y-2.5">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-[#7A6E65]">
                    Akun Uji Coba (Klik langsung isi):
                </span>
                <div class="space-y-1.5 text-xs">
                    <button
                        type="button"
                        onclick="fillForm('admin@gmail.com', 'password')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg bg-[#FAF4EE] hover:bg-[#F3E7DC] border border-[#EAE0D5] text-[#29211D] transition-all cursor-pointer"
                    >
                        <span class="font-bold text-[#B84318] px-2 py-0.5 rounded-full bg-[#FCECE2] text-[10px]">Admin</span>
                        <span class="font-mono-code text-[11px]">admin@gmail.com</span>
                    </button>
                    <button
                        type="button"
                        onclick="fillForm('manajer@gmail.com', 'password')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg bg-[#FAF4EE] hover:bg-[#F3E7DC] border border-[#EAE0D5] text-[#29211D] transition-all cursor-pointer"
                    >
                        <span class="font-bold text-[#92400E] px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[10px]">Manajer</span>
                        <span class="font-mono-code text-[11px]">manajer@gmail.com</span>
                    </button>
                    <button
                        type="button"
                        onclick="fillForm('karyawan@gmail.com', 'password')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg bg-[#FAF4EE] hover:bg-[#F3E7DC] border border-[#EAE0D5] text-[#29211D] transition-all cursor-pointer"
                    >
                        <span class="font-bold text-[#166534] px-2 py-0.5 rounded-full bg-[#DCFCE7] text-[10px]">Karyawan</span>
                        <span class="font-mono-code text-[11px]">karyawan@gmail.com</span>
                    </button>
                </div>
                <div class="text-[11px] text-[#7A6E65] text-center pt-1">
                    Password default: <span class="font-mono-code text-[#29211D] font-bold">password</span>
                </div>
            </div>
        </div>

        <p class="text-center text-xs text-[#7A6E65]">
            Tugas Akhir Pemrograman &bull; Sistem Absensi Karyawan
        </p>
    </div>

    <script>
        function fillForm(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>
