<li>
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('admin.dashboard') ? 'font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318]' : 'font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40' }}">
        <span>Dashboard</span>
    </a>
</li>
<li>
    <a href="{{ route('admin.presensi.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('admin.presensi.index') ? 'font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318]' : 'font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40' }}">
        <span>Monitoring Presensi</span>
    </a>
</li>
<li>
    <a href="{{ route('admin.presensi.kiosk') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('admin.presensi.kiosk') ? 'font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318]' : 'font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40' }}">
        <span>Kiosk QR Presensi</span>
    </a>
</li>
<li>
    <a href="{{ route('admin.karyawan.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('admin.karyawan.*') ? 'font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318]' : 'font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40' }}">
        <span>Data Karyawan</span>
    </a>
</li>
<li>
    <a href="{{ route('admin.shifts.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('admin.shifts.*') ? 'font-semibold text-[#B84318] bg-[#F3E7DC]/70 border-l-3 border-[#B84318]' : 'font-medium text-[#7A6E65] hover:text-[#29211D] hover:bg-[#F3E7DC]/40' }}">
        <span>Shift Kerja</span>
    </a>
</li>
