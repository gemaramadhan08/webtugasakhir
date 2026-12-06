@extends('layouts.app')

@section('title', 'Manajemen Karyawan - Admin')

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
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3.5">
                <div class="w-1.5 h-9 bg-[#B84318] rounded-full flex-shrink-0"></div>
                <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                    Data Karyawan
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
                Kelola akun, penugasan shift kerja, dan status aktif seluruh personil.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.karyawan.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-xs sm:text-sm font-semibold transition-all shadow-xs hover:shadow-md">
                <span>+ Tambah Karyawan Baru</span>
            </a>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-4 sm:p-5 mb-6 shadow-xs">
        <form method="GET" action="{{ route('admin.karyawan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <div class="lg:col-span-5">
                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama, email, jabatan..."
                    value="{{ request('search') }}"
                    class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2 text-xs sm:text-sm text-[#29211D] placeholder-[#A3968B] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all"
                >
            </div>
            <div class="lg:col-span-3">
                <select name="role" class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-3 py-2 text-xs sm:text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all">
                    <option value="">Semua Role</option>
                    @foreach($roles as $r)
                        <option value="{{ $r }}" {{ request('role') == $r ? 'selected' : '' }}>
                            {{ ucfirst($r) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <select name="status" class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-3 py-2 text-xs sm:text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="lg:col-span-2 flex gap-2">
                <button type="submit" class="w-full bg-[#B84318] hover:bg-[#9E3510] text-white text-xs font-semibold py-2 px-3 rounded-xl transition-all shadow-xs cursor-pointer">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'role', 'status']))
                    <a href="{{ route('admin.karyawan.index') }}" class="px-3 py-2 rounded-xl border border-[#EAE0D5] hover:bg-[#FAF4EE] text-xs font-semibold text-[#7A6E65] flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Karyawan -->
    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs">
        <div class="mb-4">
            <h2 class="font-serif-italic text-xl sm:text-2xl font-bold text-[#29211D]">Daftar Pengguna & Karyawan</h2>
            <p class="text-xs sm:text-sm text-[#7A6E65]">Total {{ $users->total() }} personil terdaftar dalam sistem.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-[#EAE0D5] text-[11px] font-bold uppercase tracking-wider text-[#7A6E65]">
                        <th class="py-3 px-3">Karyawan</th>
                        <th class="py-3 px-3">Role</th>
                        <th class="py-3 px-3">Jabatan</th>
                        <th class="py-3 px-3">Shift Kerja</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAE0D5]/50 text-xs sm:text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-[#FAF4EE]/50 transition-colors">
                            <td class="py-3.5 px-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#3B4B48] text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-[#29211D]">{{ $user->name }}</div>
                                        <div class="font-mono-code text-[11px] text-[#7A6E65]">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-3">
                                @if($user->role === 'admin')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#FFEDD5] text-[#C2410C]">Admin</span>
                                @elseif($user->role === 'manajer')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#FEF3C7] text-[#92400E]">Manajer</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#DCFCE7] text-[#166534]">Karyawan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-[#29211D]">{{ $user->jabatan ?? '-' }}</td>
                            <td class="py-3.5 px-3">
                                @if($user->shift)
                                    <div class="font-medium text-[#29211D] text-xs">{{ $user->shift->nama_shift }}</div>
                                    <div class="font-mono-code text-[10px] text-[#7A6E65]">
                                        {{ substr($user->shift->jam_masuk, 0, 5) }} - {{ substr($user->shift->jam_pulang, 0, 5) }}
                                    </div>
                                @else
                                    <span class="text-xs text-[#7A6E65]">Belum diatur</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3">
                                @if($user->status === 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E8F5E9] text-[#1B5E20]">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FEE2E2] text-[#991B1B]">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('admin.karyawan.show', $user->id) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#FAF4EE] hover:bg-[#F3E7DC] border border-[#EAE0D5] text-xs font-semibold text-[#29211D] transition-all">
                                    Detail
                                </a>
                                <a href="{{ route('admin.karyawan.edit', $user->id) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-white hover:bg-[#FAF4EE] border border-[#EAE0D5] text-xs font-semibold text-[#29211D] transition-all">
                                    Edit
                                </a>
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('admin.karyawan.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data karyawan ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#FEF2F2] hover:bg-[#FEE2E2] border border-[#FECACA] text-xs font-semibold text-[#991B1B] transition-all cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-[#7A6E65]">
                                Tidak ada data karyawan yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="mt-6 pt-4 border-t border-[#EAE0D5]">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
