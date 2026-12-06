@extends('layouts.app')

@section('title', 'Kiosk QR Presensi - Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3.5">
                <div class="w-1.5 h-9 bg-[#B84318] rounded-full flex-shrink-0"></div>
                <h1 class="font-serif-italic text-3xl sm:text-4xl font-bold text-[#29211D] leading-tight">
                    Kiosk QR Presensi Kantor
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-[#7A6E65] mt-1 ml-5">
                Tampilkan layar ini di area masuk kantor agar karyawan dapat memindai QR Code presensi.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.presensi.index') }}" class="px-4 py-2.5 rounded-xl border border-[#EAE0D5] bg-white hover:bg-[#FAF4EE] text-xs sm:text-sm font-semibold text-[#29211D] transition-all">
                Monitoring Presensi &rarr;
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: Dynamic QR Code Display -->
        <div class="lg:col-span-6 bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-8 shadow-xs flex flex-col items-center text-center">
            <div class="w-full flex items-center justify-between pb-4 mb-6 border-b border-[#EAE0D5]">
                <div class="text-left">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#7A6E65]">Waktu Server</div>
                    <div id="kiosk-clock" class="font-mono-code text-xl font-bold text-[#29211D]">
                        {{ now()->format('H:i:s') }} WIB
                    </div>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#DCFCE7] text-[#166534]">
                    <span class="w-2 h-2 rounded-full bg-[#16A34A] animate-pulse"></span>
                    QR Dinamis Aktif
                </span>
            </div>

            <!-- QR Canvas Container -->
            <div class="p-5 rounded-3xl bg-[#FAF4EE] border-2 border-[#EAE0D5] mb-5 shadow-inner">
                <canvas id="kiosk-qr-canvas" class="mx-auto rounded-xl bg-white p-2"></canvas>
            </div>

            <!-- Token Text -->
            <div class="mb-5">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#7A6E65] block mb-1">
                    Kode Token Aktif
                </span>
                <div id="qr-token-text" class="font-mono-code text-xl sm:text-2xl font-bold tracking-widest text-[#B84318] bg-[#FCECE2] px-5 py-2 rounded-xl border border-[#F2D5C4]">
                    {{ $activeToken->token }}
                </div>
            </div>

            <!-- Auto Refresh Progress -->
            <div class="w-full max-w-sm mb-6">
                <div class="flex justify-between text-[11px] text-[#7A6E65] mb-1.5">
                    <span>Pembaruan otomatis setiap 60 detik</span>
                    <span id="qr-countdown" class="font-mono-code font-semibold text-[#29211D]">60d</span>
                </div>
                <div class="w-full h-1.5 bg-[#EAE0D5] rounded-full overflow-hidden">
                    <div id="qr-progress-bar" class="h-full bg-[#B84318] transition-all duration-1000" style="width: 100%"></div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap items-center justify-center gap-3 w-full">
                <button type="button" onclick="refreshKioskQr()"
                    class="px-5 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-xs sm:text-sm font-semibold transition-all shadow-xs cursor-pointer">
                    Perbarui QR Sekarang
                </button>
                <button type="button" onclick="downloadQrPng()"
                    class="px-5 py-2.5 rounded-xl border border-[#EAE0D5] bg-white hover:bg-[#FAF4EE] text-[#29211D] text-xs sm:text-sm font-semibold transition-all cursor-pointer">
                    Download Gambar QR
                </button>
            </div>
        </div>

        <!-- Right: Live Feed Recent Scans -->
        <div class="lg:col-span-6 bg-white border border-[#ECE3D9] rounded-2xl p-6 sm:p-8 shadow-xs flex flex-col">
            <div class="flex items-center justify-between pb-4 mb-5 border-b border-[#EAE0D5]">
                <div>
                    <h2 class="font-serif-italic text-xl sm:text-2xl font-bold text-[#29211D]">
                        Aktivitas Scan Hari Ini
                    </h2>
                    <p class="text-xs text-[#7A6E65]">Daftar karyawan yang baru saja melakukan presensi.</p>
                </div>
                <span class="text-xs font-semibold text-[#B84318] bg-[#FCECE2] px-3 py-1 rounded-full">
                    {{ now()->translatedFormat('d M Y') }}
                </span>
            </div>

            <div id="recent-scans-list" class="space-y-3 flex-1">
                @forelse($recentScans as $scan)
                    <div class="flex items-center justify-between gap-3 p-3.5 rounded-xl bg-[#FAF4EE]/80 border border-[#EAE0D5]">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[#3B4B48] text-white font-bold text-sm flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($scan->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-[#29211D]">{{ $scan->user->name }}</div>
                                <div class="text-[11px] text-[#7A6E65]">
                                    {{ $scan->jam_pulang ? 'Absen Pulang' : 'Absen Masuk' }} &bull;
                                    <span class="font-mono-code font-semibold text-[#29211D]">
                                        {{ $scan->jam_pulang ? substr($scan->jam_pulang, 0, 5) : substr($scan->jam_masuk, 0, 5) }} WIB
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div>
                            @include('partials.presensi-status-badge', ['presensi' => $scan])
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-xs sm:text-sm text-[#7A6E65]">
                        Belum ada karyawan yang melakukan presensi hari ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let currentToken = @json($activeToken->token);
    let countdown = 60;

    function renderQrCanvas(tokenValue) {
        const canvas = document.getElementById('kiosk-qr-canvas');
        if (!canvas || !window.QRCode) return;

        window.QRCode.toCanvas(canvas, tokenValue, {
            width: 240,
            margin: 2,
            color: {
                dark: '#29211D',
                light: '#FFFFFF'
            }
        });
    }

    function renderRecentScans(scans) {
        const container = document.getElementById('recent-scans-list');
        if (!container) return;

        if (!scans || scans.length === 0) {
            container.innerHTML = `<div class="text-center py-12 text-xs sm:text-sm text-[#7A6E65]">Belum ada karyawan yang melakukan presensi hari ini.</div>`;
            return;
        }

        container.innerHTML = scans.map(item => {
            const initial = item.nama ? item.nama.charAt(0).toUpperCase() : '?';
            const jam = item.aktivitas === 'Absen Pulang' ? item.jam_pulang : item.jam_masuk;
            const badge = item.status === 'tepat_waktu'
                ? `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#DCFCE7] text-[#166534]">Tepat Waktu</span>`
                : `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FEF3C7] text-[#92400E]">Terlambat (${item.terlambat_menit} mnt)</span>`;

            return `
                <div class="flex items-center justify-between gap-3 p-3.5 rounded-xl bg-[#FAF4EE]/80 border border-[#EAE0D5]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#3B4B48] text-white font-bold text-sm flex items-center justify-center flex-shrink-0">${initial}</div>
                        <div>
                            <div class="text-sm font-bold text-[#29211D]">${item.nama}</div>
                            <div class="text-[11px] text-[#7A6E65]">${item.aktivitas} &bull; <span class="font-mono-code font-semibold text-[#29211D]">${jam} WIB</span></div>
                        </div>
                    </div>
                    <div>${badge}</div>
                </div>
            `;
        }).join('');
    }

    async function refreshKioskQr() {
        try {
            const response = await fetch("{{ route('admin.presensi.kiosk.refresh') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            const data = await response.json();
            currentToken = data.token;
            document.getElementById('qr-token-text').textContent = data.token;
            renderQrCanvas(data.token);
            renderRecentScans(data.recent_scans);
            countdown = 60;
        } catch (err) {
            console.error('Gagal memperbarui QR:', err);
        }
    }

    function downloadQrPng() {
        const canvas = document.getElementById('kiosk-qr-canvas');
        if (!canvas) return;
        const link = document.createElement('a');
        link.download = `qr-presensi-${currentToken}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderQrCanvas(currentToken);

        setInterval(() => {
            const now = new Date();
            const pad = n => String(n).padStart(2, '0');
            const clockEl = document.getElementById('kiosk-clock');
            if (clockEl) {
                clockEl.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} WIB`;
            }

            countdown--;
            if (countdown <= 0) {
                refreshKioskQr();
            } else {
                const countEl = document.getElementById('qr-countdown');
                const barEl = document.getElementById('qr-progress-bar');
                if (countEl) countEl.textContent = `${countdown}d`;
                if (barEl) barEl.style.width = `${(countdown / 60) * 100}%`;
            }
        }, 1000);
    });
</script>
@endpush
