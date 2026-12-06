<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekap Presensi - {{ $periodeLabel }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            body {
                background: #FFFFFF !important;
                color: #000000 !important;
            }
            .no-print {
                display: none !important;
            }
            .print-container {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-[#FAF4EE] text-[#29211D] p-4 sm:p-8 font-sans antialiased">
    <!-- Toolbar Aksi (Disembunyikan saat print) -->
    <div class="no-print max-w-5xl mx-auto mb-6 bg-white border border-[#ECE3D9] rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-3">
            <a href="{{ $backRoute }}" class="px-4 py-2 rounded-xl border border-[#EAE0D5] hover:bg-[#FAF4EE] text-xs font-semibold text-[#7A6E65]">
                &larr; Kembali
            </a>
            <form method="GET" class="flex items-center gap-2">
                <label class="text-xs font-semibold text-[#7A6E65]">Periode:</label>
                <input type="month" name="bulan" value="{{ $bulan }}" onchange="this.form.submit()"
                    class="bg-[#FAF4EE] border border-[#EAE0D5] rounded-xl px-3 py-1.5 text-xs text-[#29211D]">
            </form>
        </div>

        <button type="button" onclick="window.print()"
            class="px-5 py-2.5 rounded-xl bg-[#B84318] hover:bg-[#9E3510] text-white text-xs sm:text-sm font-semibold transition-all shadow-xs cursor-pointer">
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- Lembar Laporan -->
    <div class="print-container max-w-5xl mx-auto bg-white border border-[#ECE3D9] rounded-2xl p-8 sm:p-10 shadow-xs">
        <!-- Kop Laporan -->
        <div class="border-b-2 border-[#29211D] pb-5 mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <div class="text-xs font-bold uppercase tracking-widest text-[#B84318]">Sistem Informasi Presensi Karyawan</div>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#29211D] mt-1">Laporan Rekapitulasi Kehadiran Bulanan</h1>
                <p class="text-xs text-[#7A6E65] mt-1">Divisi HRD &amp; Operasional &bull; Format Resmi Cetak / Arsip PDF</p>
            </div>
            <div class="text-left sm:text-right text-xs">
                <div class="text-[#7A6E65]">Periode Laporan:</div>
                <div class="text-base font-bold text-[#29211D]">{{ $periodeLabel }}</div>
                <div class="text-[11px] text-[#7A6E65] mt-0.5">Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
            </div>
        </div>

        <!-- Tabel 1: Ringkasan Per Karyawan -->
        <h2 class="text-sm font-bold uppercase tracking-wider text-[#29211D] mb-3">I. Rekapitulasi Per Karyawan</h2>
        <div class="overflow-x-auto mb-8">
            <table class="w-full text-left text-xs border-collapse border border-[#D8CEC3]">
                <thead>
                    <tr class="bg-[#F7EBE1] text-[#29211D]">
                        <th class="border border-[#D8CEC3] py-2.5 px-3">No</th>
                        <th class="border border-[#D8CEC3] py-2.5 px-3">Nama Karyawan</th>
                        <th class="border border-[#D8CEC3] py-2.5 px-3">Jabatan / Shift</th>
                        <th class="border border-[#D8CEC3] py-2.5 px-3 text-center">Tepat Waktu</th>
                        <th class="border border-[#D8CEC3] py-2.5 px-3 text-center">Terlambat</th>
                        <th class="border border-[#D8CEC3] py-2.5 px-3 text-center">Izin / Cuti</th>
                        <th class="border border-[#D8CEC3] py-2.5 px-3 text-center">Alpha</th>
                        <th class="border border-[#D8CEC3] py-2.5 px-3 text-center">Total Hadir</th>
                        <th class="border border-[#D8CEC3] py-2.5 px-3 text-right">Akumulasi Telat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekap as $index => $row)
                        <tr>
                            <td class="border border-[#D8CEC3] py-2 px-3 text-center">{{ $index + 1 }}</td>
                            <td class="border border-[#D8CEC3] py-2 px-3 font-semibold">{{ $row['karyawan']->name }}</td>
                            <td class="border border-[#D8CEC3] py-2 px-3 text-[#7A6E65]">
                                {{ $row['karyawan']->jabatan ?? 'Karyawan' }} &bull; {{ $row['karyawan']->shift?->nama_shift ?? 'Reguler' }}
                            </td>
                            <td class="border border-[#D8CEC3] py-2 px-3 text-center font-semibold text-[#166534]">{{ $row['tepat_waktu'] }}</td>
                            <td class="border border-[#D8CEC3] py-2 px-3 text-center font-semibold text-[#92400E]">{{ $row['terlambat'] }}</td>
                            <td class="border border-[#D8CEC3] py-2 px-3 text-center font-semibold text-[#3730A3]">{{ $row['izin'] }}</td>
                            <td class="border border-[#D8CEC3] py-2 px-3 text-center font-semibold text-[#991B1B]">{{ $row['alpha'] }}</td>
                            <td class="border border-[#D8CEC3] py-2 px-3 text-center font-bold">{{ $row['total_hadir'] }}</td>
                            <td class="border border-[#D8CEC3] py-2 px-3 text-right">{{ $row['total_menit_telat'] }} menit</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="border border-[#D8CEC3] py-4 text-center text-[#7A6E65]">Belum ada data karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tabel 2: Rincian Harian -->
        <h2 class="text-sm font-bold uppercase tracking-wider text-[#29211D] mb-3">II. Rincian Catatan Kehadiran ({{ $detailLogs->count() }} Data)</h2>
        <div class="overflow-x-auto mb-10">
            <table class="w-full text-left text-xs border-collapse border border-[#D8CEC3]">
                <thead>
                    <tr class="bg-[#FAF4EE] text-[#29211D]">
                        <th class="border border-[#D8CEC3] py-2 px-3">Tanggal</th>
                        <th class="border border-[#D8CEC3] py-2 px-3">Nama Karyawan</th>
                        <th class="border border-[#D8CEC3] py-2 px-3 text-center">Masuk</th>
                        <th class="border border-[#D8CEC3] py-2 px-3 text-center">Pulang</th>
                        <th class="border border-[#D8CEC3] py-2 px-3 text-center">Durasi</th>
                        <th class="border border-[#D8CEC3] py-2 px-3">Status</th>
                        <th class="border border-[#D8CEC3] py-2 px-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($detailLogs as $log)
                        <tr>
                            <td class="border border-[#D8CEC3] py-1.5 px-3 whitespace-nowrap">{{ $log->tanggal->format('d/m/Y') }}</td>
                            <td class="border border-[#D8CEC3] py-1.5 px-3 font-semibold">{{ $log->user->name ?? '-' }}</td>
                            <td class="border border-[#D8CEC3] py-1.5 px-3 text-center">{{ $log->jam_masuk ? substr($log->jam_masuk, 0, 5) : '-' }}</td>
                            <td class="border border-[#D8CEC3] py-1.5 px-3 text-center">{{ $log->jam_pulang ? substr($log->jam_pulang, 0, 5) : '-' }}</td>
                            <td class="border border-[#D8CEC3] py-1.5 px-3 text-center">{{ $log->durasi_kerja }}</td>
                            <td class="border border-[#D8CEC3] py-1.5 px-3 capitalize">
                                {{ str_replace('_', ' ', $log->status) }}
                                @if($log->status === 'terlambat') ({{ $log->terlambat_menit }}m) @endif
                            </td>
                            <td class="border border-[#D8CEC3] py-1.5 px-3 text-[#7A6E65]">{{ $log->catatan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="border border-[#D8CEC3] py-4 text-center text-[#7A6E65]">Tidak ada catatan presensi pada bulan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Area Tanda Tangan -->
        <div class="grid grid-cols-2 gap-8 pt-6 text-xs">
            <div></div>
            <div class="text-center sm:text-right">
                <div class="inline-block text-center min-w-[200px]">
                    <p>Mengetahui,</p>
                    <p class="font-bold">Manajer Operasional / HRD</p>
                    <div class="h-20"></div>
                    <p class="font-bold border-t border-[#29211D] pt-1">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-[#7A6E65] capitalize">{{ auth()->user()->jabatan ?? auth()->user()->role }}</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
