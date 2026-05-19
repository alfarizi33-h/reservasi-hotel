<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalPemesanan = Reservation::where('user_id', $user->id)->count();
        $pendingPemesanan = Reservation::where('user_id', $user->id)->where('status_reservasi', 'pending')->count();
        $berhasilPemesanan = Reservation::where('user_id', $user->id)->where('status_reservasi', 'booking_berhasil')->count();
        $selesaiPemesanan = Reservation::where('user_id', $user->id)->where('status_reservasi', 'selesai')->count();

        $pemesananTerbaru = Reservation::with('room')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $kamarTersedia = Room::where('status', 'kosong')->count();

        return view('tamu.dashboard', compact(
            'totalPemesanan',
            'pendingPemesanan',
            'berhasilPemesanan',
            'selesaiPemesanan',
            'pemesananTerbaru',
            'kamarTersedia'
        ));
    }
}
