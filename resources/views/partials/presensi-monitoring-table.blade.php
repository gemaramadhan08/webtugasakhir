<div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <h2 class="font-serif-italic text-xl sm:text-2xl font-bold text-[#29211D]">Log Kehadiran Karyawan</h2>
            <p class="text-xs sm:text-sm text-[#7A6E65]">Menampilkan {{ $presensis->total() }} catatan presensi terdaftar.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-[#EAE0D5] text-[11px] font-bold uppercase tracking-wider text-[#7A6E65]">
                    <th class="py-3 px-3">Karyawan</th>
                    <th class="py-3 px-3">Tanggal</th>
                    <th class="py-3 px-3">Shift</th>
                    <th class="py-3 px-3">Masuk</th>
                    <th class="py-3 px-3">Pulang</th>
                    <th class="py-3 px-3">Durasi</th>
                    <th class="py-3 px-3">Metode</th>
                    <th class="py-3 px-3">Status</th>
                    @if($allowDelete ?? false)
                        <th class="py-3 px-3 text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-[#EAE0D5]/50 text-xs sm:text-sm">
                @forelse($presensis as $item)
                    <tr class="hover:bg-[#FAF4EE]/50 transition-colors">
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-[#3B4B48] text-white font-bold text-xs flex items-center justify-center flex-shrink-0">
                                    {{ strtoupper(substr($item->user->name ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-[#29211D]">{{ $item->user->name ?? '-' }}</div>
                                    <div class="text-[11px] text-[#7A6E65]">{{ $item->user->jabatan ?? 'Karyawan' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 font-medium text-[#29211D] whitespace-nowrap">
                            {{ $item->tanggal->translatedFormat('d M Y') }}
                        </td>
                        <td class="py-3.5 px-3 text-xs text-[#7A6E65] whitespace-nowrap">
                            {{ $item->shift?->nama_shift ?? 'Reguler' }}
                        </td>
                        <td class="py-3.5 px-3 font-mono-code font-semibold text-[#29211D] whitespace-nowrap">
                            {{ $item->jam_masuk ? substr($item->jam_masuk, 0, 5) : '-' }}
                        </td>
                        <td class="py-3.5 px-3 font-mono-code font-semibold text-[#29211D] whitespace-nowrap">
                            {{ $item->jam_pulang ? substr($item->jam_pulang, 0, 5) : '-' }}
                        </td>
                        <td class="py-3.5 px-3 font-mono-code text-xs text-[#7A6E65] whitespace-nowrap">
                            {{ $item->durasi_kerja }}
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            @if($item->metode_masuk === 'qr_scan')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-[#FCECE2] text-[#B84318]">
                                    QR Scan
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-[#FAF4EE] border border-[#EAE0D5] text-[#7A6E65] capitalize">
                                    {{ str_replace('_', ' ', $item->metode_masuk ?? 'Manual') }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            @include('partials.presensi-status-badge', ['presensi' => $item])
                        </td>
                        @if($allowDelete ?? false)
                            <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.presensi.edit', $item->id) }}" class="px-2.5 py-1 rounded-lg bg-[#FAF4EE] hover:bg-[#F3E7DC] border border-[#EAE0D5] text-[#29211D] text-xs font-semibold transition-all">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.presensi.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus catatan presensi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#FEF2F2] hover:bg-[#FEE2E2] text-[#991B1B] text-xs font-semibold transition-all cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ ($allowDelete ?? false) ? 9 : 8 }}" class="py-8 text-center text-[#7A6E65]">
                            Belum ada data presensi yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($presensis->hasPages())
        <div class="mt-5 pt-4 border-t border-[#EAE0D5]">
            {{ $presensis->links() }}
        </div>
    @endif
</div>
