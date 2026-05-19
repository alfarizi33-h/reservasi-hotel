<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'kode_kamar',
        'check_in',
        'check_out',
        'lama_malam',
        'total',
        'metode_pembayaran',
        'promo_code',
        'promo_discount',
        'lucky_spin_reward_id',
        'status_reservasi',
        'status_bayar',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function luckySpinReward()
    {
        return $this->belongsTo(LuckySpinReward::class);
    }
}
