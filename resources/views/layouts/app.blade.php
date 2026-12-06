<!DOCTYPE html>
<html lang="id" class="h-full bg-[#FAF4EE]">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Presensi Karyawan')</title>

    <!-- Google Fonts: Playfair Display, Source Sans 3, Fira Code -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&family=Source+Sans+3:wght@400;500;600;700&display=swap"
        rel="stylesheet">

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

        .font-serif-normal {
            font-family: 'Playfair Display', serif;
        }

        .font-mono-code {
            font-family: 'Fira Code', monospace;
        }
    </style>
    @stack('styles')
</head>

<body class="h-full bg-[#FAF4EE] text-[#29211D] antialiased">
    <div id="app-container" class="min-h-full">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" onclick="toggleSidebar()"
            class="fixed inset-0 z-40 bg-black/40 backdrop-blur-xs transition-opacity duration-300 hidden lg:hidden">
        </div>

        <!-- Sidebar (Desktop & Mobile Slide-over) -->
        <aside id="main-sidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-[#FAF4EE] border-r border-[#EAE0D5] flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0">
            <!-- Sidebar Header -->
            <div class="px-6 py-6 border-b border-[#EAE0D5] flex items-center justify-between">
                <div>
                    <h2 class="font-serif-normal text-xl font-bold text-[#29211D] leading-tight">Presensi Karyawan</h2>
                    <span class="text-[11px] font-semibold tracking-wider uppercase text-[#7A6E65]">Sistem Presensi
                        Atelier</span>
                </div>
                <!-- Close Button for Mobile -->
                <button type="button" onclick="toggleSidebar()"
                    class="lg:hidden p-1.5 rounded-lg text-[#7A6E65] hover:bg-[#F3E7DC] hover:text-[#29211D]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                <div class="px-3 pb-2 text-[11px] font-bold tracking-wider uppercase text-[#7A6E65]">
                    Menu Utama
                </div>
                <ul class="space-y-1">
                    @includeIf('partials.sidebar-' . Auth::user()->role)
                    <li class="pt-3 mt-3 border-t border-[#EAE0D5]">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('profile.*') ? 'font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318]' : 'font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40' }}">
                            <span>Profil Saya</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Sidebar Footer (Logout) -->
            <div class="p-4 border-t border-[#EAE0D5]">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-xs font-semibold text-[#7A6E65] hover:text-[#B71C1C] hover:bg-[#FDF2F2] rounded-lg border border-[#EAE0D5] transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="cursor-pointer">Keluar Akun</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="lg:pl-64 flex flex-col min-h-screen">
            <!-- Topbar Header -->
            <header
                class="sticky top-0 z-30 bg-[#FAF4EE]/90 backdrop-blur-md border-b border-[#EAE0D5] px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger Toggle -->
                    <button type="button" onclick="toggleSidebar()"
                        class="lg:hidden p-2 rounded-lg text-[#7A6E65] hover:bg-[#F3E7DC] hover:text-[#29211D]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <!-- Search Input (Pill) -->
                    @php
                        $searchRoute = match (Auth::user()->role) {
                            'admin' => route('admin.presensi.index'),
                            'manajer' => route('manajer.presensi.index'),
                            default => route('karyawan.presensi.index'),
                        };
                    @endphp
                    <form method="GET" action="{{ $searchRoute }}" class="hidden sm:block relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari data presensi..."
                            class="w-64 lg:w-72 bg-[#EDE4DA] text-xs text-[#29211D] placeholder-[#8C7F75] rounded-full px-4 py-2 border-none focus:outline-none focus:ring-2 focus:ring-[#B84318] transition-all">
                    </form>
                </div>

                <!-- User Profile Chip -->
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 group" title="Kelola Profil & Kata Sandi">
                    <div class="hidden sm:block text-right leading-tight">
                        <div class="text-xs font-bold text-[#29211D] group-hover:text-[#B84318] transition-colors">{{ Auth::user()->name }}</div>
                        <div class="text-[11px] font-semibold text-[#B84318] capitalize">{{ Auth::user()->role }}</div>
                    </div>
                    <div
                        class="w-9 h-9 rounded-full bg-[#3B4B48] group-hover:bg-[#B84318] text-white flex items-center justify-center font-bold text-xs border-2 border-[#EAE0D5] transition-colors">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </a>
            </header>

            <!-- Page Content -->
            <main class="flex-1 w-full px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                @if (session('success'))
                    <div
                        class="mb-6 p-4 rounded-xl border border-[#BBF7D0] bg-[#F0FDF4] text-[#166534] text-sm flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 flex-shrink-0 text-[#16A34A]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="mb-6 p-4 rounded-xl border border-[#FECACA] bg-[#FEF2F2] text-[#991B1B] text-sm flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 flex-shrink-0 text-[#DC2626]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Drawer Toggle Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('main-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const isClosed = sidebar.classList.contains('-translate-x-full');

            if (isClosed) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
    @stack('scripts')
</body>

</html>
