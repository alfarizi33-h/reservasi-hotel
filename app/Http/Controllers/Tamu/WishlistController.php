<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyPoint;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\Room;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with('room')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('tamu.wishlist.index', compact('wishlists'));
    }

    public function toggle(Room $room)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->where('room_id', $room->id)->first();

        if ($wishlist) {
            $wishlist->delete();
            return back()->with('success', 'Kamar dihapus dari wishlist.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
        ]);

        return back()->with('success', 'Kamar ditambahkan ke wishlist.');
    }
}
