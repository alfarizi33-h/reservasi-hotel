<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = User::karyawan();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('username', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }

        $employees = $query->latest()->paginate(10);

        return view('karyawan.employees.index', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users,username|min:3|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'foto_profil' => 'nullable|image|max:2048',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'karyawan';
        $validated['is_active'] = true;

        if ($request->hasFile('foto_profil')) {
            $validated['foto_profil'] = $request->file('foto_profil')->store('profiles', 'public');
        }

        User::create($validated);

        return redirect()->route('karyawan.employees.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        if ($user->role !== 'karyawan') {
            abort(404);
        }

        $validated = $request->validate([
            'username' => 'required|unique:users,username,'.$user->id.'|min:3|max:50',
            'email' => 'required|email|unique:users,email,'.$user->id.'|nullable',
            'foto_profil' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $validated['foto_profil'] = $request->file('foto_profil')->store('profiles', 'public');
        }

        $user->update($validated);

        return redirect()->route('karyawan.employees.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function updatePassword(Request $request, User $user)
    {
        if ($user->role !== 'karyawan') {
            abort(404);
        }

        $validated = $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('karyawan.employees.index')->with('success', 'Password karyawan berhasil diubah.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->role !== 'karyawan') {
            abort(404);
        }

        $user->update(['is_active' => ! $user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('karyawan.employees.index')->with('success', "Karyawan berhasil {$status}.");
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'karyawan') {
            abort(404);
        }

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->delete();

        return redirect()->route('karyawan.employees.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}
