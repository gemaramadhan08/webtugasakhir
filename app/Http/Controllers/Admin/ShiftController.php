<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::withCount('users')->latest()->paginate(10);
        return view('admin.shifts.index', compact('shifts'));
    }

    public function create()
    {
        return view('admin.shifts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_shift' => 'required|string|max:100',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i',
            'toleransi_menit' => 'required|integer|min:0|max:120',
            'keterangan' => 'nullable|string|max:500',
        ]);

        Shift::create($validated);

        return redirect()->route('admin.shifts.index')->with('success', 'Shift kerja baru berhasil ditambahkan.');
    }

    public function edit(Shift $shift)
    {
        return view('admin.shifts.edit', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        $validated = $request->validate([
            'nama_shift' => 'required|string|max:100',
            'jam_masuk' => 'required',
            'jam_pulang' => 'required',
            'toleransi_menit' => 'required|integer|min:0|max:120',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $shift->update($validated);

        return redirect()->route('admin.shifts.index')->with('success', 'Data shift kerja berhasil diperbarui.');
    }

    public function destroy(Shift $shift)
    {
        if ($shift->users()->count() > 0) {
            return back()->with('error', 'Shift tidak dapat dihapus karena masih digunakan oleh beberapa karyawan.');
        }

        $shift->delete();

        return redirect()->route('admin.shifts.index')->with('success', 'Shift kerja berhasil dihapus.');
    }
}
