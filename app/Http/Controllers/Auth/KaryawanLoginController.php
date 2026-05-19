<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KaryawanLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.karyawan-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('karyawan')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::guard('karyawan')->user();

            if ($user->role !== 'karyawan') {
                Auth::guard('karyawan')->logout();

                return back()->withErrors(['username' => 'Akun ini bukan akun karyawan.']);
            }

            if (! $user->is_active) {
                Auth::guard('karyawan')->logout();

                return back()->withErrors(['username' => 'Akun Anda telah dinonaktifkan.']);
            }

            return redirect()->intended(route('karyawan.dashboard'));
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::guard('karyawan')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('karyawan.login');
    }
}
