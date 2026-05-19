<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyPoint;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Reservation;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    use LogsActivity;

    public function index(Request $request)
    {
        $query = Reservation::with(['user', 'room']);

        if ($request->filled('status')) {
            $query->where('status_reservasi', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('username', 'like', '%'.$request->search.'%');
            });
        }

        $reservations = $query->latest()->paginate(10);

        return view('karyawan.reservations.index', compact('reservations'));
    }

    public function confirm(Reservation $reservation)
    {
        $reservation->update(['status_reservasi' => 'booking_berhasil']);
        $reservation->room->update(['status' => 'terisi']);

        Notification::create([
            'user_id' => $reservation->user_id,
            'type' => 'reservation_confirmed',
            'message' => "Pemesanan kamar {$reservation->kode_kamar} Anda telah dikonfirmasi!",
            'link' => route('tamu.reservations.show', $reservation),
        ]);

        $this->logActivity('confirm', 'Reservation', $reservation->id, "Konfirmasi pemesanan {$reservation->kode_kamar}");

        return redirect()->route('karyawan.reservations.index')->with('success', 'Pemesanan berhasil dikonfirmasi.');
    }

    public function reject(Reservation $reservation)
    {
        $reservation->update(['status_reservasi' => 'ditolak']);

        Notification::create([
            'user_id' => $reservation->user_id,
            'type' => 'reservation_rejected',
            'message' => "Pemesanan kamar {$reservation->kode_kamar} Anda ditolak. Silakan hubungi kami untuk informasi lebih lanjut.",
            'link' => route('tamu.reservations.show', $reservation),
        ]);

        $this->logActivity('reject', 'Reservation', $reservation->id, "Tolak pemesanan {$reservation->kode_kamar}");

        return redirect()->route('karyawan.reservations.index')->with('success', 'Pemesanan berhasil ditolak.');
    }

    public function complete(Reservation $reservation)
    {
        $reservation->update([
            'status_reservasi' => 'selesai',
            'status_bayar' => 'lunas',
        ]);
        $reservation->room->update(['status' => 'kosong']);

        // Award loyalty points: 1 point per Rp 100,000
        $pointsEarned = floor($reservation->total / 100000);
        if ($pointsEarned > 0) {
            $loyalty = LoyaltyPoint::firstOrCreate(['user_id' => $reservation->user_id]);
            $loyalty->increment('points', $pointsEarned);
            $loyalty->increment('total_earned', $pointsEarned);
        }

        $this->logActivity('complete', 'Reservation', $reservation->id, "Selesaikan pemesanan {$reservation->kode_kamar}");

        return redirect()->route('karyawan.reservations.index')->with('success', 'Pemesanan berhasil diselesaikan. Kamar telah dikosongkan.');
    }

    public function sendMessage(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Message::create([
            'reservation_id' => $reservation->id,
            'from_user_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        Notification::create([
            'user_id' => $reservation->user_id,
            'type' => 'new_message',
            'message' => 'Karyawan mengirim pesan tentang pemesanan Anda.',
            'link' => route('tamu.reservations.show', $reservation),
        ]);

        $this->logActivity('message', 'Reservation', $reservation->id, "Kirim pesan untuk pemesanan {$reservation->kode_kamar}");

        return redirect()->route('karyawan.reservations.index')->with('success', 'Pesan berhasil dikirim.');
    }

    public function destroy(Reservation $reservation)
    {
        $this->logActivity('delete', 'Reservation', $reservation->id, "Hapus pemesanan {$reservation->kode_kamar}");
        $reservation->delete();

        return redirect()->route('karyawan.reservations.index')->with('success', 'Riwayat pemesanan berhasil dihapus.');
    }
}
