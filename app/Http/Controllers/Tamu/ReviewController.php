<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $reservation = Reservation::where('id', $validated['reservation_id'])
            ->where('user_id', Auth::id())
            ->where('status_reservasi', 'selesai')
            ->firstOrFail();

        $existingReview = Review::where('reservation_id', $reservation->id)->first();
        if ($existingReview) {
            return back()->withErrors(['error' => 'Anda sudah memberikan review untuk pemesanan ini.']);
        }

        Review::create([
            'user_id' => Auth::id(),
            'room_id' => $reservation->room_id,
            'reservation_id' => $reservation->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Terima kasih atas review Anda!');
    }
}
