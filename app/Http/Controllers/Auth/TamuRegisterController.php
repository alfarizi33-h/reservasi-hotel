<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TamuRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.tamu-register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users,username|min:3|max:50',
            'password' => 'required|min:6|confirmed',
            'email' => 'required|email|unique:users,email',
            'asal_kota' => 'required|string|max:100',
            'alamat_lengkap' => 'required|string|max:500',
            'nomor_hp' => 'required|string|max:20',
            'umur' => 'required|integer|min:17|max:120',
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'email' => $validated['email'],
            'role' => 'tamu',
            'asal_kota' => $validated['asal_kota'],
            'alamat_lengkap' => $validated['alamat_lengkap'],
            'nomor_hp' => $validated['nomor_hp'],
            'umur' => $validated['umur'],
            'is_active' => true,
        ]);

        Auth::guard('tamu')->login($user);

        return redirect()->route('tamu.dashboard');
    }
}
