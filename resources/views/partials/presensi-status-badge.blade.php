@if($presensi->status === 'tepat_waktu')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#DCFCE7] text-[#166534]">
        Tepat Waktu
    </span>
@elseif($presensi->status === 'terlambat')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FEF3C7] text-[#92400E]">
        Terlambat ({{ $presensi->terlambat_menit }} mnt)
    </span>
@elseif($presensi->status === 'izin')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E0E7FF] text-[#3730A3]">
        Izin / Cuti
    </span>
@else
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FEE2E2] text-[#991B1B]">
        Alpha
    </span>
@endif
