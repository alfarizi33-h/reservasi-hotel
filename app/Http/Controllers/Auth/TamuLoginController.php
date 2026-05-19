<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TamuLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.tamu-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('tamu')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::guard('tamu')->user();

            if ($user->role !== 'tamu') {
                Auth::guard('tamu')->logout();

                return back()->withErrors(['username' => 'Akun ini bukan akun tamu.']);
            }

            if (! $user->is_active) {
                Auth::guard('tamu')->logout();

                return back()->withErrors(['username' => 'Akun Anda telah dinonaktifkan.']);
            }

            return redirect()->intended(route('tamu.dashboard'));
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::guard('tamu')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('tamu.login');
    }
}
