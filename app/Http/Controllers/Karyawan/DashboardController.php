<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKamar = Room::count();
        $kamarTerisi = Room::where('status', 'terisi')->count();
        $kamarKosong = Room::where('status', 'kosong')->count();
        $pendingReservasi = Reservation::where('status_reservasi', 'pending')->count();
        $totalPendapatan = Reservation::where('status_reservasi', 'selesai')->sum('total');
        $totalTamu = User::where('role', 'tamu')->count();

        $pemesananTerbaru = Reservation::with(['user', 'room'])
            ->latest()
            ->take(10)
            ->get();

        return view('karyawan.dashboard', compact(
            'totalKamar',
            'kamarTerisi',
            'kamarKosong',
            'pendingReservasi',
            'totalPendapatan',
            'totalTamu',
            'pemesananTerbaru'
        ));
    }
}
