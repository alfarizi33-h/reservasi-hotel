<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $query = User::tamu();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('username', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%')
                    ->orWhere('asal_kota', 'like', '%'.$request->search.'%');
            });
        }

        $guests = $query->latest()->paginate(10);

        return view('karyawan.guests.index', compact('guests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users,username|min:3|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'asal_kota' => 'required|string|max:100',
            'alamat_lengkap' => 'required|string|max:500',
            'nomor_hp' => 'required|string|max:20',
            'umur' => 'required|integer|min:17|max:120',
            'foto_profil' => 'nullable|image|max:2048',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'tamu';
        $validated['is_active'] = true;

        if ($request->hasFile('foto_profil')) {
            $validated['foto_profil'] = $request->file('foto_profil')->store('profiles', 'public');
        }

        User::create($validated);

        return redirect()->route('karyawan.guests.index')->with('success', 'Tamu berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        if ($user->role !== 'tamu') {
            abort(404);
        }

        $validated = $request->validate([
            'username' => 'required|unique:users,username,'.$user->id.'|min:3|max:50',
            'email' => 'required|email|unique:users,email,'.$user->id.'|nullable',
            'asal_kota' => 'required|string|max:100',
            'alamat_lengkap' => 'required|string|max:500',
            'nomor_hp' => 'required|string|max:20',
            'umur' => 'required|integer|min:17|max:120',
            'foto_profil' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $validated['foto_profil'] = $request->file('foto_profil')->store('profiles', 'public');
        }

        $user->update($validated);

        return redirect()->route('karyawan.guests.index')->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function updatePassword(Request $request, User $user)
    {
        if ($user->role !== 'tamu') {
            abort(404);
        }

        $validated = $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('karyawan.guests.index')->with('success', 'Password tamu berhasil diubah.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->role !== 'tamu') {
            abort(404);
        }

        $user->update(['is_active' => ! $user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('karyawan.guests.index')->with('success', "Tamu berhasil {$status}.");
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'tamu') {
            abort(404);
        }

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->delete();

        return redirect()->route('karyawan.guests.index')->with('success', 'Tamu berhasil dihapus.');
    }
}
