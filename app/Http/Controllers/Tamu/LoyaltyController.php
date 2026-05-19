<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyPoint;
use App\Models\Promotion;
use Illuminate\Support\Facades\Auth;

class LoyaltyController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $loyalty = LoyaltyPoint::firstOrCreate(
            ['user_id' => $user->id],
            ['points' => 0, 'total_earned' => 0, 'total_redeemed' => 0]
        );

        $promotions = Promotion::where('is_active', true)
            ->where('end_date', '>=', now())
            ->latest()
            ->get();

        $tiers = [
            ['name' => 'Bronze', 'min' => 0, 'max' => 99, 'color' => '#cd7f32', 'benefit' => 'Member Area'],
            ['name' => 'Silver', 'min' => 100, 'max' => 499, 'color' => '#c0c0c0', 'benefit' => 'Diskon 5%'],
            ['name' => 'Gold', 'min' => 500, 'max' => 999, 'color' => '#ffd700', 'benefit' => 'Diskon 10% + Late Checkout'],
            ['name' => 'Platinum', 'min' => 1000, 'max' => 999999, 'color' => '#e5e4e2', 'benefit' => 'Diskon 15% + Free Upgrade'],
        ];

        $currentTier = collect($tiers)->firstWhere(fn($t) => $loyalty->total_earned >= $t['min']);
        $nextTier = collect($tiers)->firstWhere(fn($t) => $t['min'] > $loyalty->total_earned);

        return view('tamu.loyalty.index', compact('loyalty', 'promotions', 'tiers', 'currentTier', 'nextTier'));
    }
}
