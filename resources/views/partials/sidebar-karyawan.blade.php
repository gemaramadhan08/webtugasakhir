<li>
    <a href="{{ route('karyawan.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('karyawan.dashboard') ? 'font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318]' : 'font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40' }}">
        <span>Dashboard</span>
    </a>
</li>
<li>
    <a href="{{ route('karyawan.presensi.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('karyawan.presensi.*') ? 'font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318]' : 'font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40' }}">
        <span>Presensi & Scan QR</span>
    </a>
</li>
<li>
    <a href="{{ route('karyawan.izin.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('karyawan.izin.*') ? 'font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318]' : 'font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40' }}">
        <span>Pengajuan Izin / Cuti</span>
    </a>
</li>
