@extends('layouts.app')

@section('title', 'Manajemen Shift Kerja - Admin')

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
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3.5">
                <div class="w-1.5 h-9 bg-[#B84318] rounded-full flex-shrink-0"></div>
                <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                    Shift Kerja
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
                Kelola jam kerja operasional dan toleransi keterlambatan presensi.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.shifts.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-xs sm:text-sm font-semibold transition-all shadow-xs hover:shadow-md">
                <span>+ Tambah Shift Baru</span>
            </a>
        </div>
    </div>

    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs">
        <div class="mb-4">
            <h2 class="font-serif-italic text-xl sm:text-2xl font-bold text-[#29211D]">Daftar Jadwal Shift</h2>
            <p class="text-xs sm:text-sm text-[#7A6E65]">Total {{ $shifts->total() }} jadwal shift terdaftar dalam sistem.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-[#EAE0D5] text-[11px] font-bold uppercase tracking-wider text-[#7A6E65]">
                        <th class="py-3 px-3">Nama Shift</th>
                        <th class="py-3 px-3">Jam Kerja</th>
                        <th class="py-3 px-3">Toleransi</th>
                        <th class="py-3 px-3">Karyawan</th>
                        <th class="py-3 px-3">Keterangan</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAE0D5]/50 text-xs sm:text-sm">
                    @forelse($shifts as $shift)
                        <tr class="hover:bg-[#FAF4EE]/50 transition-colors">
                            <td class="py-3.5 px-3 font-semibold text-[#29211D]">{{ $shift->nama_shift }}</td>
                            <td class="py-3.5 px-3 font-mono-code text-xs text-[#29211D]">
                                {{ substr($shift->jam_masuk, 0, 5) }} &ndash; {{ substr($shift->jam_pulang, 0, 5) }} WIB
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F7EBE1] text-[#B84318]">
                                    {{ $shift->toleransi_menit }} Menit
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-[#29211D]">
                                <span class="font-bold">{{ $shift->users_count }}</span>
                                <span class="text-xs text-[#7A6E65]">orang</span>
                            </td>
                            <td class="py-3.5 px-3 text-xs text-[#7A6E65] max-w-xs truncate">{{ $shift->keterangan ?? '-' }}</td>
                            <td class="py-3.5 px-3 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('admin.shifts.edit', $shift->id) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#FAF4EE] hover:bg-[#F3E7DC] border border-[#EAE0D5] text-xs font-semibold text-[#29211D] transition-all">
                                    Edit
                                </a>
                                <form action="{{ route('admin.shifts.destroy', $shift->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus shift ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#FEF2F2] hover:bg-[#FEE2E2] border border-[#FECACA] text-xs font-semibold text-[#991B1B] transition-all cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-[#7A6E65]">
                                Belum ada jadwal shift. Klik tombol di atas untuk menambah baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($shifts->hasPages())
            <div class="mt-6 pt-4 border-t border-[#EAE0D5]">
                {{ $shifts->links() }}
            </div>
        @endif
    </div>
@endsection
