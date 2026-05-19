<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoyaltyPoint extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'points', 'total_earned', 'total_redeemed'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getLevelAttribute()
    {
        $total = $this->total_earned ?? 0;
        if ($total >= 1000) return 'Platinum';
        if ($total >= 500) return 'Gold';
        if ($total >= 100) return 'Silver';
        return 'Bronze';
    }

    public function getNextLevelAttribute()
    {
        $total = $this->total_earned ?? 0;
        if ($total < 100) return ['name' => 'Silver', 'points' => 100];
        if ($total < 500) return ['name' => 'Gold', 'points' => 500];
        if ($total < 1000) return ['name' => 'Platinum', 'points' => 1000];
        return ['name' => 'Max Level', 'points' => 1000];
    }

    public function getLevelProgressAttribute()
    {
        $total = $this->total_earned ?? 0;
        $next = $this->next_level['points'];
        if ($total >= 1000) return 100;
        if ($total < 100) return ($total / 100) * 100;
        if ($total < 500) return (($total - 100) / 400) * 100;
        if ($total < 1000) return (($total - 500) / 500) * 100;
        return 100;
    }
}
