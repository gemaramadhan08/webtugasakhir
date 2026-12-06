@extends('layouts.app')

@section('title', 'Pengajuan Izin & Cuti - Karyawan')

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
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3.5">
                <div class="w-1.5 h-9 bg-[#16A34A] rounded-full flex-shrink-0"></div>
                <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                    Pengajuan Izin & Cuti
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
                Kelola dan pantau status permohonan izin, sakit, atau cuti tahunan Anda.
            </p>
        </div>
        <div>
            <a href="{{ route('karyawan.izin.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-xs sm:text-sm font-semibold transition-all shadow-xs hover:shadow-md">
                <span>+ Buat Pengajuan Baru</span>
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-4 sm:p-5 mb-6 shadow-xs">
        <form method="GET" action="{{ route('karyawan.izin.index') }}" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-12 gap-3 items-center">
            <div class="lg:col-span-5">
                <select name="status" class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-3 py-2 text-xs sm:text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="lg:col-span-4">
                <select name="jenis" class="w-full bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-3 py-2 text-xs sm:text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white transition-all">
                    <option value="">Semua Jenis</option>
                    <option value="izin" {{ request('jenis') == 'izin' ? 'selected' : '' }}>Izin Tidak Masuk</option>
                    <option value="sakit" {{ request('jenis') == 'sakit' ? 'selected' : '' }}>Sakit / Medis</option>
                    <option value="cuti" {{ request('jenis') == 'cuti' ? 'selected' : '' }}>Cuti Tahunan</option>
                </select>
            </div>
            <div class="lg:col-span-3 flex gap-2">
                <button type="submit" class="w-full bg-[#B84318] hover:bg-[#9E3510] text-white text-xs font-semibold py-2 px-3 rounded-xl transition-all shadow-xs cursor-pointer">
                    Filter
                </button>
                @if(request()->hasAny(['status', 'jenis']))
                    <a href="{{ route('karyawan.izin.index') }}" class="px-3 py-2 rounded-xl border border-[#EAE0D5] hover:bg-[#FAF4EE] text-xs font-semibold text-[#7A6E65] flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Izin -->
    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs">
        <div class="mb-4">
            <h2 class="font-serif-italic text-xl sm:text-2xl font-bold text-[#29211D]">Riwayat Pengajuan Saya</h2>
            <p class="text-xs sm:text-sm text-[#7A6E65]">Total {{ $izins->total() }} permohonan telah tercatat.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-[#EAE0D5] text-[11px] font-bold uppercase tracking-wider text-[#7A6E65]">
                        <th class="py-3 px-3">Jenis</th>
                        <th class="py-3 px-3">Periode Tanggal</th>
                        <th class="py-3 px-3">Alasan</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Keterangan Manajer</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAE0D5]/50 text-xs sm:text-sm">
                    @forelse($izins as $izin)
                        <tr class="hover:bg-[#FAF4EE]/50 transition-colors">
                            <td class="py-3.5 px-3 font-semibold text-[#29211D] capitalize">{{ $izin->jenis }}</td>
                            <td class="py-3.5 px-3">
                                <div class="font-medium text-[#29211D]">
                                    {{ $izin->tanggal_mulai->format('d M Y') }} &ndash; {{ $izin->tanggal_selesai->format('d M Y') }}
                                </div>
                                <div class="text-[11px] text-[#7A6E65]">
                                    {{ $izin->tanggal_mulai->diffInDays($izin->tanggal_selesai) + 1 }} hari kerja
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-[#29211D] max-w-xs truncate">{{ $izin->alasan }}</td>
                            <td class="py-3.5 px-3">
                                @if($izin->status === 'disetujui')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E8F5E9] text-[#1B5E20]">Disetujui</span>
                                @elseif($izin->status === 'ditolak')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FEE2E2] text-[#991B1B]">Ditolak</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FEF3C7] text-[#92400E]">Pending</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-xs text-[#7A6E65] max-w-xs">
                                @if($izin->catatan_manajer)
                                    <div>{{ $izin->catatan_manajer }}</div>
                                    @if($izin->approver)
                                        <div class="text-[10px] text-[#A3968B]">Oleh: {{ $izin->approver->name }}</div>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-right space-x-1 whitespace-nowrap">
                                @if($izin->status === 'pending')
                                    <a href="{{ route('karyawan.izin.edit', $izin->id) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#FAF4EE] hover:bg-[#F3E7DC] border border-[#EAE0D5] text-xs font-semibold text-[#29211D] transition-all">
                                        Edit
                                    </a>
                                    <form action="{{ route('karyawan.izin.destroy', $izin->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#FEF2F2] hover:bg-[#FEE2E2] border border-[#FECACA] text-xs font-semibold text-[#991B1B] transition-all cursor-pointer">
                                            Batal
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-[#A3968B]">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-[#7A6E65]">
                                Anda belum memiliki riwayat pengajuan izin/cuti.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($izins->hasPages())
            <div class="mt-6 pt-4 border-t border-[#EAE0D5]">
                {{ $izins->links() }}
            </div>
        @endif
    </div>
@endsection
