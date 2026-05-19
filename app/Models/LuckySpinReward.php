<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuckySpinReward extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reward_type',
        'reward_label',
        'points',
        'discount_percent',
        'promo_code',
        'expires_at',
        'used_at',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reservation()
    {
        return $this->hasOne(Reservation::class);
    }

    public function getIsVoucherAttribute(): bool
    {
        return in_array($this->reward_type, ['discount_5', 'discount_15', 'free_room'], true);
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->is_voucher && ! $this->used_at && (! $this->expires_at || $this->expires_at->isFuture());
    }
}
