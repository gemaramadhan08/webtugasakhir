<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('shift')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->paginate(10)->withQueryString();
        $roles = ['admin', 'manajer', 'karyawan'];

        return view('admin.karyawan.index', compact('users', 'roles'));
    }

    public function create()
    {
        $shifts = Shift::all();
        return view('admin.karyawan.create', compact('shifts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,manajer,karyawan',
            'nomor_telepon' => 'nullable|string|max:20',
            'jabatan' => 'nullable|string|max:100',
            'shift_id' => 'nullable|exists:shifts,id',
            'status' => 'required|in:aktif,nonaktif',
            'tanggal_bergabung' => 'nullable|date',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.karyawan.index')->with('success', 'Data karyawan baru berhasil ditambahkan.');
    }

    public function show(User $karyawan)
    {
        $karyawan->load([
            'shift',
            'pengajuanIzins' => function ($q) {
                $q->latest()->take(5);
            },
            'presensis' => function ($q) {
                $q->with('shift')->orderByDesc('tanggal')->take(10);
            },
        ]);

        return view('admin.karyawan.show', compact('karyawan'));
    }

    public function edit(User $karyawan)
    {
        $shifts = Shift::all();
        return view('admin.karyawan.edit', compact('karyawan', 'shifts'));
    }

    public function update(Request $request, User $karyawan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($karyawan->id)],
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,manajer,karyawan',
            'nomor_telepon' => 'nullable|string|max:20',
            'jabatan' => 'nullable|string|max:100',
            'shift_id' => 'nullable|exists:shifts,id',
            'status' => 'required|in:aktif,nonaktif',
            'tanggal_bergabung' => 'nullable|date',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $karyawan->update($validated);

        return redirect()->route('admin.karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(User $karyawan)
    {
        if (auth()->id() === $karyawan->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $karyawan->delete();

        return redirect()->route('admin.karyawan.index')->with('success', 'Data karyawan berhasil dihapus.');
    }
}
