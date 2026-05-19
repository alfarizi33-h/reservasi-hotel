<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\LuckySpinReward;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PromoController extends Controller
{
    public function check(Request $request)
    {
        $code = $request->query('code');

        $spinReward = LuckySpinReward::where('user_id', Auth::id())
            ->where('promo_code', $code)
            ->whereIn('reward_type', ['discount_5', 'discount_15', 'free_room'])
            ->whereNull('used_at')
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->first();

        if ($spinReward) {
            return response()->json([
                'valid' => true,
                'discount' => $spinReward->discount_percent,
                'title' => $spinReward->reward_label,
            ]);
        }

        $promo = Promotion::where('code', $code)
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        if ($promo) {
            return response()->json([
                'valid' => true,
                'discount' => $promo->discount_percent,
                'title' => $promo->title,
            ]);
        }

        return response()->json(['valid' => false]);
    }
}
