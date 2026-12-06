<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\PengajuanIzin;
use Illuminate\Http\Request;

class PengajuanIzinController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->pengajuanIzins()->with('approver')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $izins = $query->paginate(10)->withQueryString();

        return view('karyawan.izin.index', compact('izins'));
    }

    public function create()
    {
        return view('karyawan.izin.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:izin,sakit,cuti',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string|max:1000',
        ]);

        auth()->user()->pengajuanIzins()->create($validated);

        return redirect()->route('karyawan.izin.index')->with('success', 'Pengajuan izin berhasil dikirim dan menunggu persetujuan manajer.');
    }

    public function edit(PengajuanIzin $izin)
    {
        // Hanya bisa diedit jika milik sendiri dan masih pending
        if ($izin->user_id !== auth()->id() || $izin->status !== 'pending') {
            return redirect()->route('karyawan.izin.index')->with('error', 'Pengajuan yang sudah diproses atau bukan milik Anda tidak dapat diubah.');
        }

        return view('karyawan.izin.edit', compact('izin'));
    }

    public function update(Request $request, PengajuanIzin $izin)
    {
        if ($izin->user_id !== auth()->id() || $izin->status !== 'pending') {
            return redirect()->route('karyawan.izin.index')->with('error', 'Pengajuan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'jenis' => 'required|in:izin,sakit,cuti',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string|max:1000',
        ]);

        $izin->update($validated);

        return redirect()->route('karyawan.izin.index')->with('success', 'Perubahan pengajuan izin berhasil disimpan.');
    }

    public function destroy(PengajuanIzin $izin)
    {
        if ($izin->user_id !== auth()->id() || $izin->status !== 'pending') {
            return redirect()->route('karyawan.izin.index')->with('error', 'Pengajuan tidak dapat dibatalkan.');
        }

        $izin->delete();

        return redirect()->route('karyawan.izin.index')->with('success', 'Pengajuan izin berhasil dibatalkan.');
    }
}
