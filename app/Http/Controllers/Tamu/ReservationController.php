<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\LuckySpinReward;
use App\Models\Promotion;
use App\Models\Reservation;
use App\Models\Room;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function create(Room $room)
    {
        return view('tamu.reservations.create', compact('room'));
    }

    public function store(Request $request, Room $room)
    {
        if (! $room->is_bookable) {
            return back()->withErrors(['error' => 'Kamar ini tidak tersedia untuk dipesan saat ini.']);
        }

        $validated = $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'metode_pembayaran' => 'required|in:cash,transfer_bank,e_wallet',
            'payment_channel' => 'nullable|required_unless:metode_pembayaran,cash|string|max:50',
            'promo_code' => 'nullable|string|max:50',
            'promo_discount' => 'nullable|integer|min:0|max:100',
        ]);

        $paymentChannels = [
            'transfer_bank' => ['BCA', 'Mandiri', 'BRI', 'BNI', 'CIMB Niaga'],
            'e_wallet' => ['DANA', 'OVO', 'GoPay', 'ShopeePay', 'LinkAja'],
        ];

        if ($validated['metode_pembayaran'] !== 'cash') {
            $allowedChannels = $paymentChannels[$validated['metode_pembayaran']];

            if (! in_array($validated['payment_channel'], $allowedChannels, true)) {
                return back()
                    ->withErrors(['payment_channel' => 'Pilihan pembayaran tidak valid.'])
                    ->withInput();
            }
        }

        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $lamaMalam = $checkIn->diffInDays($checkOut);
        $subtotal = $lamaMalam * $room->harga;

        $promoDiscount = 0;
        $promoCode = null;
        $luckySpinReward = null;

        if (! empty($validated['promo_code']) && ! empty($validated['promo_discount'])) {
            $luckySpinReward = LuckySpinReward::where('user_id', Auth::id())
                ->where('promo_code', $validated['promo_code'])
                ->whereIn('reward_type', ['discount_5', 'discount_15', 'free_room'])
                ->whereNull('used_at')
                ->where(function ($query) {
                    $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
                })
                ->first();

            if ($luckySpinReward && $luckySpinReward->discount_percent == $validated['promo_discount']) {
                $promoDiscount = $luckySpinReward->discount_percent;
                $promoCode = $validated['promo_code'];
            } else {
                $luckySpinReward = null;
                $promo = Promotion::where('code', $validated['promo_code'])
                    ->where('is_active', true)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->first();

                if ($promo && $promo->discount_percent == $validated['promo_discount']) {
                    $promoDiscount = $validated['promo_discount'];
                    $promoCode = $validated['promo_code'];
                }
            }
        }

        $total = $subtotal - ($subtotal * ($promoDiscount / 100));
        $metodePembayaran = match ($validated['metode_pembayaran']) {
            'transfer_bank' => 'Transfer Bank - '.$validated['payment_channel'],
            'e_wallet' => 'E-Wallet - '.$validated['payment_channel'],
            default => 'cash',
        };

        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'kode_kamar' => $room->kode_kamar,
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'lama_malam' => $lamaMalam,
            'total' => $total,
            'metode_pembayaran' => $metodePembayaran,
            'promo_code' => $promoCode,
            'promo_discount' => $promoDiscount,
            'lucky_spin_reward_id' => $luckySpinReward?->id,
            'status_reservasi' => 'pending',
            'status_bayar' => 'belum_lunas',
        ]);

        if ($luckySpinReward) {
            $luckySpinReward->update(['used_at' => now()]);
        }

        return redirect()->route('tamu.reservations.history')->with('success', 'Pemesanan berhasil dibuat. Menunggu konfirmasi karyawan.');
    }

    public function history()
    {
        $reservations = Reservation::with(['room', 'messages', 'review'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('tamu.reservations.history', compact('reservations'));
    }

    public function show(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        $reservation->load(['room', 'messages.fromUser', 'review']);

        return view('tamu.reservations.show', compact('reservation'));
    }

    public function destroy(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->status_reservasi === 'booking_berhasil') {
            return back()->withErrors(['error' => 'Tidak dapat menghapus pemesanan yang sudah dikonfirmasi.']);
        }

        $reservation->delete();

        return redirect()->route('tamu.reservations.history')->with('success', 'Riwayat pemesanan berhasil dihapus.');
    }

    public function printBill(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        $reservation->load(['room', 'user']);

        $pdf = Pdf::loadView('tamu.reservations.bill', compact('reservation'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'Helvetica',
            ]);

        return $pdf->download('invoice-'.$reservation->kode_kamar.'-'.date('Y-m-d').'.pdf');
    }
}
