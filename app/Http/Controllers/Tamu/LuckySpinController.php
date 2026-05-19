<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyPoint;
use App\Models\LuckySpinReward;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LuckySpinController extends Controller
{
    private function prizes(): array
    {
        return [
            ['type' => 'points_5', 'label' => 'Bonus 5 Loyalty Points', 'points' => 5, 'weight' => 24, 'tier' => 'common'],
            ['type' => 'points_10', 'label' => 'Bonus 10 Loyalty Points', 'points' => 10, 'weight' => 18, 'tier' => 'common'],
            ['type' => 'points_15', 'label' => 'Bonus 15 Loyalty Points', 'points' => 15, 'weight' => 12, 'tier' => 'rare'],
            ['type' => 'discount_5', 'label' => 'Voucher Diskon Kamar 5%', 'discount' => 5, 'weight' => 16, 'tier' => 'rare'],
            ['type' => 'discount_15', 'label' => 'Voucher Diskon Kamar 15%', 'discount' => 15, 'weight' => 8, 'tier' => 'epic'],
            ['type' => 'zonk', 'label' => 'Zonk - Coba Lagi Nanti', 'weight' => 18, 'tier' => 'zonk'],
            ['type' => 'free_room', 'label' => 'Voucher Kamar Gratis', 'discount' => 100, 'weight' => 4, 'tier' => 'legendary'],
        ];
    }

    public function index()
    {
        $user = Auth::user();
        $earnedTokens = $this->earnedTokens($user->id);
        $usedTokens = $this->usedTokens($user->id);
        $availableTokens = max(0, $earnedTokens - $usedTokens);
        $rewards = LuckySpinReward::where('user_id', $user->id)->latest()->take(12)->get();
        $activeVouchers = LuckySpinReward::where('user_id', $user->id)
            ->whereIn('reward_type', ['discount_5', 'discount_15', 'free_room'])
            ->whereNull('used_at')
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->latest()
            ->get();

        return view('tamu.lucky-spin.index', [
            'prizes' => $this->prizes(),
            'earnedTokens' => $earnedTokens,
            'usedTokens' => $usedTokens,
            'availableTokens' => $availableTokens,
            'rewards' => $rewards,
            'activeVouchers' => $activeVouchers,
        ]);
    }

    public function spin(): JsonResponse
    {
        $user = Auth::user();
        $availableTokens = max(0, $this->earnedTokens($user->id) - $this->usedTokens($user->id));

        if ($availableTokens < 1) {
            return response()->json([
                'success' => false,
                'message' => 'Token spin belum tersedia. Token didapat dari booking yang berhasil.',
            ], 422);
        }

        $prizes = $this->prizes();
        $prize = $this->pickPrize($prizes);
        $promoCode = null;
        $expiresAt = null;

        if (isset($prize['discount'])) {
            $promoCode = $this->generatePromoCode($prize['type']);
            $expiresAt = now()->addDays(30);
        }

        $reward = LuckySpinReward::create([
            'user_id' => $user->id,
            'reward_type' => $prize['type'],
            'reward_label' => $prize['label'],
            'points' => $prize['points'] ?? 0,
            'discount_percent' => $prize['discount'] ?? null,
            'promo_code' => $promoCode,
            'expires_at' => $expiresAt,
            'meta' => ['tier' => $prize['tier']],
        ]);

        if (($prize['points'] ?? 0) > 0) {
            $loyalty = LoyaltyPoint::firstOrCreate(
                ['user_id' => $user->id],
                ['points' => 0, 'total_earned' => 0, 'total_redeemed' => 0]
            );
            $loyalty->increment('points', $prize['points']);
            $loyalty->increment('total_earned', $prize['points']);
        }

        $segmentIndex = collect($prizes)->search(fn ($item) => $item['type'] === $prize['type']);

        return response()->json([
            'success' => true,
            'available_tokens' => $availableTokens - 1,
            'segment_index' => $segmentIndex,
            'reward' => [
                'type' => $reward->reward_type,
                'label' => $reward->reward_label,
                'tier' => $prize['tier'],
                'points' => $reward->points,
                'discount_percent' => $reward->discount_percent,
                'promo_code' => $reward->promo_code,
                'expires_at' => $reward->expires_at?->format('d M Y'),
            ],
        ]);
    }

    private function earnedTokens(int $userId): int
    {
        return Reservation::where('user_id', $userId)
            ->whereIn('status_reservasi', ['booking_berhasil', 'selesai'])
            ->count();
    }

    private function usedTokens(int $userId): int
    {
        return LuckySpinReward::where('user_id', $userId)->count();
    }

    private function pickPrize(array $prizes): array
    {
        $totalWeight = array_sum(array_column($prizes, 'weight'));
        $pick = random_int(1, $totalWeight);

        foreach ($prizes as $prize) {
            $pick -= $prize['weight'];

            if ($pick <= 0) {
                return $prize;
            }
        }

        return $prizes[0];
    }

    private function generatePromoCode(string $type): string
    {
        $prefix = match ($type) {
            'discount_5' => 'SPIN5',
            'discount_15' => 'SPIN15',
            'free_room' => 'FREEROOM',
            default => 'SPIN',
        };

        do {
            $code = $prefix.'-'.Str::upper(Str::random(6));
        } while (LuckySpinReward::where('promo_code', $code)->exists());

        return $code;
    }
}
