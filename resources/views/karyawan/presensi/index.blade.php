@extends('layouts.app')

@section('title', 'Presensi & Scan QR - Karyawan')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3.5">
                <div class="w-1.5 h-9 bg-[#B84318] rounded-full flex-shrink-0"></div>
                <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                    Presensi &amp; Scan QR
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
                @if(auth()->user()->shift)
                    Jadwal Aktif: <strong class="text-[#29211D]">{{ auth()->user()->shift->nama_shift }}</strong>
                    ({{ substr(auth()->user()->shift->jam_masuk, 0, 5) }} &ndash; {{ substr(auth()->user()->shift->jam_pulang, 0, 5) }} WIB &bull; Toleransi {{ auth()->user()->shift->toleransi_menit }} menit)
                @else
                    Jadwal Default: <strong class="text-[#29211D]">Reguler</strong> (08:00 &ndash; 17:00 WIB &bull; Toleransi 15 menit)
                @endif
            </p>
        </div>

        <div class="bg-[#F7EBE1] border border-[#EAE0D5] rounded-2xl px-4 py-2.5 flex items-center gap-3 self-start sm:self-auto">
            <div class="text-right">
                <div id="live-clock" class="font-mono-code text-lg sm:text-xl font-bold text-[#29211D] leading-none">
                    {{ now()->format('H:i:s') }} WIB
                </div>
                <div class="text-[11px] text-[#7A6E65] mt-0.5">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Top Section: QR Scanner & Status Hari Ini -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        <!-- Left Column: Multi-mode Scanner -->
        <div class="lg:col-span-7 bg-white border border-[#ECE3D9] rounded-2xl p-5 sm:p-7 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h2 class="font-serif-italic text-xl sm:text-2xl font-bold text-[#29211D]">
                        Pemindai QR Kehadiran
                    </h2>
                    <p class="text-xs text-[#7A6E65]">
                        Arahkan kamera ke QR Code di Kiosk kantor atau gunakan unggah gambar / kode token.
                    </p>
                </div>
                @if($presensiHariIni && $presensiHariIni->jam_masuk && $presensiHariIni->jam_pulang)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#DCFCE7] text-[#166534]">
                        Presensi Hari Ini Selesai
                    </span>
                @elseif($presensiHariIni && $presensiHariIni->jam_masuk)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#FEF3C7] text-[#92400E]">
                        Mode Berikutnya: Absen Pulang
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#FCECE2] text-[#B84318]">
                        Mode Berikutnya: Absen Masuk
                    </span>
                @endif
            </div>

            <!-- Live AJAX Scan Notification -->
            <div id="scan-feedback" class="hidden mb-5 p-4 rounded-xl border text-sm"></div>

            <!-- Mode Tabs -->
            <div class="flex flex-wrap gap-2 p-1.5 bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl mb-5">
                <button type="button" onclick="switchScanTab('camera')" id="tab-btn-camera"
                    class="flex-1 min-w-[110px] py-2 px-3 rounded-lg text-xs font-semibold transition-all cursor-pointer bg-[#B84318] text-white shadow-xs">
                    Kamera Live
                </button>
                <button type="button" onclick="switchScanTab('upload')" id="tab-btn-upload"
                    class="flex-1 min-w-[110px] py-2 px-3 rounded-lg text-xs font-semibold transition-all cursor-pointer text-[#7A6E65] hover:text-[#29211D]">
                    Upload Gambar QR
                </button>
                <button type="button" onclick="switchScanTab('token')" id="tab-btn-token"
                    class="flex-1 min-w-[110px] py-2 px-3 rounded-lg text-xs font-semibold transition-all cursor-pointer text-[#7A6E65] hover:text-[#29211D]">
                    Input Token / Manual
                </button>
            </div>

            <!-- Panel 1: Kamera Live -->
            <div id="tab-panel-camera" class="space-y-4">
                <div class="relative rounded-2xl overflow-hidden border-2 border-dashed border-[#D38E75] bg-[#FAF4EE] min-h-[260px] flex flex-col items-center justify-center p-4">
                    <div id="qr-reader" class="w-full max-w-sm mx-auto rounded-xl overflow-hidden"></div>
                    <div id="camera-placeholder" class="text-center py-8 px-4">
                        <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-[#FCECE2] text-[#B84318] flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-[#29211D]">Kamera Siap Memindai QR Code</p>
                        <p class="text-xs text-[#7A6E65] mt-1 max-w-md mx-auto">
                            Klik tombol di bawah untuk mengaktifkan webcam atau kamera belakang ponsel Anda.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex gap-2">
                        <button type="button" id="btn-start-camera" onclick="startCameraScanner()"
                            class="px-5 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-xs sm:text-sm font-semibold transition-all shadow-xs cursor-pointer">
                            Aktifkan Kamera
                        </button>
                        <button type="button" id="btn-stop-camera" onclick="stopCameraScanner()"
                            class="hidden px-5 py-2.5 rounded-xl border border-[#EAE0D5] bg-white hover:bg-[#FAF4EE] text-[#29211D] text-xs sm:text-sm font-semibold transition-all cursor-pointer">
                            Matikan Kamera
                        </button>
                    </div>
                    <span class="text-[11px] text-[#7A6E65]">
                        Tip: Akses kamera membutuhkan HTTPS atau <code class="font-mono-code text-[#B84318]">localhost</code>.
                    </span>
                </div>
            </div>

            <!-- Panel 2: Upload Gambar QR -->
            <div id="tab-panel-upload" class="hidden space-y-4">
                <div class="rounded-2xl border-2 border-dashed border-[#D38E75] bg-[#FAF4EE] p-6 sm:p-8 text-center">
                    <div id="qr-file-reader" class="hidden"></div>
                    <label for="qr-input-file" class="cursor-pointer block">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-[#FCECE2] text-[#B84318] flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="text-sm font-semibold text-[#29211D] block">Pilih atau Lepas Gambar QR Code</span>
                        <span class="text-xs text-[#7A6E65] block mt-1">
                            Format PNG/JPG hasil unduhan atau tangkapan layar dari Kiosk QR Kantor.
                        </span>
                        <span class="inline-block mt-4 px-4 py-2 rounded-xl bg-[#B84318] text-white text-xs font-semibold hover:bg-[#9E3510] transition-all">
                            Pilih File Gambar QR
                        </span>
                        <input type="file" id="qr-input-file" accept="image/*" class="hidden" onchange="scanQrImageFile(this)">
                    </label>
                </div>
            </div>

            <!-- Panel 3: Input Token QR / Fallback Manual -->
            <div id="tab-panel-token" class="hidden space-y-6">
                <form action="{{ route('karyawan.presensi.scan') }}" method="POST" class="p-4 sm:p-5 rounded-xl bg-[#FAF4EE] border border-[#EAE0D5] space-y-3">
                    @csrf
                    <div>
                        <label for="token" class="block text-xs font-bold uppercase tracking-wider text-[#29211D] mb-1">
                            Masukkan Kode Token QR Kiosk
                        </label>
                        <p class="text-[11px] text-[#7A6E65] mb-2">
                            Ketik kode token yang tertera di bawah QR Code layar Kiosk (contoh: <code class="font-mono-code">ATELIER-XXXXXX</code>).
                        </p>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <input type="text" name="token" id="token" required placeholder="ATELIER-XXXXXX"
                                class="flex-1 bg-white border border-[#EAE0D5] rounded-xl px-4 py-2.5 text-sm font-mono-code uppercase text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318]">
                            <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-xs sm:text-sm font-semibold transition-all shadow-xs cursor-pointer">
                                Validasi &amp; Absen
                            </button>
                        </div>
                    </div>
                </form>

                <form action="{{ route('karyawan.presensi.manual') }}" method="POST" class="p-4 sm:p-5 rounded-xl bg-white border border-[#ECE3D9] space-y-3">
                    @csrf
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#29211D]">
                                Presensi Manual (Alternatif Tanpa Kamera)
                            </h3>
                            <p class="text-[11px] text-[#7A6E65]">
                                Gunakan tombol ini apabila perangkat kamera sedang bermasalah. Tercatat dengan metode <span class="font-semibold">Manual</span>.
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="text" name="catatan" placeholder="Catatan opsional (misal: WFH / kamera bermasalah)..."
                            class="flex-1 bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-4 py-2 text-xs sm:text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318] focus:bg-white">
                        @if($presensiHariIni && $presensiHariIni->jam_masuk && $presensiHariIni->jam_pulang)
                            <button type="button" disabled class="px-5 py-2 rounded-xl bg-[#EAE0D5] text-[#7A6E65] text-xs font-semibold cursor-not-allowed">
                                Sudah Lengkap Hari Ini
                            </button>
                        @elseif($presensiHariIni && $presensiHariIni->jam_masuk)
                            <button type="submit" class="px-5 py-2 rounded-xl bg-[#29211D] hover:bg-black text-white text-xs font-semibold transition-all cursor-pointer">
                                Catat Absen Pulang Manual
                            </button>
                        @else
                            <button type="submit" class="px-5 py-2 rounded-xl bg-[#29211D] hover:bg-black text-white text-xs font-semibold transition-all cursor-pointer">
                                Catat Absen Masuk Manual
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Status Hari Ini & Statistik Bulanan -->
        <div class="lg:col-span-5 flex flex-col gap-5">
            <!-- Status Hari Ini Card -->
            <div class="bg-[#F7EBE1] border border-[#EAE0D5] rounded-2xl p-6 shadow-xs flex-1">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#7A6E65]">Kehadiran Hari Ini</span>
                    @if($presensiHariIni)
                        @include('partials.presensi-status-badge', ['presensi' => $presensiHariIni])
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-white text-[#7A6E65] border border-[#EAE0D5]">
                            Belum Absen
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-white rounded-xl p-4 border border-[#ECE3D9]">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#7A6E65]">Jam Masuk</div>
                        <div class="font-mono-code text-2xl font-bold text-[#29211D] mt-1">
                            {{ $presensiHariIni?->jam_masuk ? substr($presensiHariIni->jam_masuk, 0, 5) : '--:--' }}
                        </div>
                        <div class="text-[11px] text-[#7A6E65] mt-1 capitalize">
                            {{ $presensiHariIni?->metode_masuk ? str_replace('_', ' ', $presensiHariIni->metode_masuk) : 'Menunggu scan' }}
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-4 border border-[#ECE3D9]">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#7A6E65]">Jam Pulang</div>
                        <div class="font-mono-code text-2xl font-bold text-[#29211D] mt-1">
                            {{ $presensiHariIni?->jam_pulang ? substr($presensiHariIni->jam_pulang, 0, 5) : '--:--' }}
                        </div>
                        <div class="text-[11px] text-[#7A6E65] mt-1 capitalize">
                            {{ $presensiHariIni?->metode_pulang ? str_replace('_', ' ', $presensiHariIni->metode_pulang) : ($presensiHariIni?->jam_masuk ? 'Belum pulang' : '-') }}
                        </div>
                    </div>
                </div>

                <div class="bg-white/80 rounded-xl px-4 py-3 border border-[#ECE3D9] flex items-center justify-between text-xs">
                    <span class="text-[#7A6E65]">Total Durasi Kerja</span>
                    <span class="font-mono-code font-bold text-[#29211D]">
                        {{ $presensiHariIni?->durasi_kerja ?? '-' }}
                    </span>
                </div>
            </div>

            <!-- 3 Mini Monthly Stats -->
            <div class="grid grid-cols-3 gap-3">
                <div class="bg-white border border-[#ECE3D9] rounded-2xl p-4 text-center shadow-xs">
                    <div class="text-[11px] font-semibold text-[#7A6E65]">Total Hadir</div>
                    <div class="font-serif-normal text-2xl font-bold text-[#29211D] mt-1">{{ $totalHadir }}</div>
                </div>
                <div class="bg-white border border-[#ECE3D9] rounded-2xl p-4 text-center shadow-xs">
                    <div class="text-[11px] font-semibold text-[#166534]">Tepat Waktu</div>
                    <div class="font-serif-normal text-2xl font-bold text-[#166534] mt-1">{{ $totalTepatWaktu }}</div>
                </div>
                <div class="bg-white border border-[#ECE3D9] rounded-2xl p-4 text-center shadow-xs">
                    <div class="text-[11px] font-semibold text-[#92400E]">Terlambat</div>
                    <div class="font-serif-normal text-2xl font-bold text-[#92400E] mt-1">{{ $totalTerlambat }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Presensi Bulanan -->
    <div class="bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <div>
                <h2 class="font-serif-italic text-xl sm:text-2xl font-bold text-[#29211D]">Riwayat Presensi Anda</h2>
                <p class="text-xs sm:text-sm text-[#7A6E65]">Catatan kehadiran bulanan berdasarkan shift kerja.</p>
            </div>
            <form method="GET" action="{{ route('karyawan.presensi.index') }}" class="flex items-center gap-2">
                <input type="month" name="bulan" value="{{ $bulan }}" onchange="this.form.submit()"
                    class="bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-3 py-2 text-xs sm:text-sm text-[#29211D] focus:outline-none focus:ring-2 focus:ring-[#B84318]">
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-[#EAE0D5] text-[11px] font-bold uppercase tracking-wider text-[#7A6E65]">
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Shift</th>
                        <th class="py-3 px-3">Masuk</th>
                        <th class="py-3 px-3">Pulang</th>
                        <th class="py-3 px-3">Durasi</th>
                        <th class="py-3 px-3">Metode</th>
                        <th class="py-3 px-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAE0D5]/50 text-xs sm:text-sm">
                    @forelse($riwayatPresensi as $item)
                        <tr class="hover:bg-[#FAF4EE]/50 transition-colors">
                            <td class="py-3.5 px-3 font-semibold text-[#29211D] whitespace-nowrap">
                                {{ $item->tanggal->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3.5 px-3 text-[#7A6E65] whitespace-nowrap">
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
                            <td class="py-3.5 px-3 capitalize text-xs text-[#7A6E65] whitespace-nowrap">
                                {{ str_replace('_', ' ', $item->metode_masuk ?? '-') }}
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                @include('partials.presensi-status-badge', ['presensi' => $item])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-[#7A6E65]">
                                Belum ada catatan presensi pada periode bulan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($riwayatPresensi->hasPages())
            <div class="mt-5 pt-4 border-t border-[#EAE0D5]">
                {{ $riwayatPresensi->links() }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    // Live Clock WIB
    setInterval(() => {
        const now = new Date();
        const pad = n => String(n).padStart(2, '0');
        const el = document.getElementById('live-clock');
        if (el) {
            el.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} WIB`;
        }
    }, 1000);

    let html5QrScanner = null;
    let isScanning = false;
    let scanLock = false;

    function switchScanTab(tab) {
        ['camera', 'upload', 'token'].forEach(name => {
            const panel = document.getElementById(`tab-panel-${name}`);
            const btn = document.getElementById(`tab-btn-${name}`);
            if (name === tab) {
                panel.classList.remove('hidden');
                btn.classList.add('bg-[#B84318]', 'text-white', 'shadow-xs');
                btn.classList.remove('text-[#7A6E65]');
            } else {
                panel.classList.add('hidden');
                btn.classList.remove('bg-[#B84318]', 'text-white', 'shadow-xs');
                btn.classList.add('text-[#7A6E65]');
            }
        });

        if (tab !== 'camera' && isScanning) {
            stopCameraScanner();
        }
    }

    function showFeedback(success, message) {
        const box = document.getElementById('scan-feedback');
        box.classList.remove('hidden', 'bg-[#F0FDF4]', 'border-[#BBF7D0]', 'text-[#166534]', 'bg-[#FEF2F2]', 'border-[#FECACA]', 'text-[#991B1B]');
        if (success) {
            box.classList.add('bg-[#F0FDF4]', 'border-[#BBF7D0]', 'text-[#166534]');
        } else {
            box.classList.add('bg-[#FEF2F2]', 'border-[#FECACA]', 'text-[#991B1B]');
        }
        box.innerHTML = `<strong>${success ? 'Berhasil!' : 'Gagal:'}</strong> ${message}`;
    }

    async function submitScannedToken(decodedText) {
        if (scanLock) return;
        scanLock = true;

        try {
            const response = await fetch("{{ route('karyawan.presensi.scan') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ token: decodedText })
            });

            const data = await response.json();
            showFeedback(data.success, data.message);

            if (data.success) {
                await stopCameraScanner();
                setTimeout(() => window.location.reload(), 1200);
            } else {
                setTimeout(() => { scanLock = false; }, 2000);
            }
        } catch (err) {
            showFeedback(false, 'Terjadi gangguan koneksi saat memvalidasi QR.');
            setTimeout(() => { scanLock = false; }, 2000);
        }
    }

    async function startCameraScanner() {
        if (!window.Html5Qrcode) {
            showFeedback(false, 'Library scanner QR belum termuat. Silakan refresh halaman.');
            return;
        }

        const placeholder = document.getElementById('camera-placeholder');
        const btnStart = document.getElementById('btn-start-camera');
        const btnStop = document.getElementById('btn-stop-camera');

        try {
            html5QrScanner = new window.Html5Qrcode("qr-reader");
            placeholder.classList.add('hidden');
            btnStart.classList.add('hidden');
            btnStop.classList.remove('hidden');

            await html5QrScanner.start(
                { facingMode: "environment" },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (decodedText) => {
                    submitScannedToken(decodedText);
                },
                () => {}
            );
            isScanning = true;
        } catch (err) {
            placeholder.classList.remove('hidden');
            btnStart.classList.remove('hidden');
            btnStop.classList.add('hidden');
            showFeedback(false, 'Tidak dapat mengakses kamera. Pastikan izin kamera aktif atau gunakan tab "Upload Gambar QR" / "Input Token".');
        }
    }

    async function stopCameraScanner() {
        if (html5QrScanner && isScanning) {
            try {
                await html5QrScanner.stop();
                await html5QrScanner.clear();
            } catch (e) {}
            isScanning = false;
        }
        document.getElementById('camera-placeholder').classList.remove('hidden');
        document.getElementById('btn-start-camera').classList.remove('hidden');
        document.getElementById('btn-stop-camera').classList.add('hidden');
    }

    async function scanQrImageFile(input) {
        if (!input.files || input.files.length === 0) return;
        const file = input.files[0];

        if (!window.Html5Qrcode) {
            showFeedback(false, 'Library scanner belum siap.');
            return;
        }

        const fileScanner = new window.Html5Qrcode("qr-file-reader");
        try {
            const decodedText = await fileScanner.scanFile(file, true);
            await submitScannedToken(decodedText);
        } catch (err) {
            showFeedback(false, 'QR Code tidak terbaca dari gambar tersebut. Pastikan gambar jelas dan tidak terpotong.');
        } finally {
            input.value = '';
        }
    }
</script>
@endpush
