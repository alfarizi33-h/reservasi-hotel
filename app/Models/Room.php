<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_kamar',
        'tipe',
        'bed',
        'harga',
        'status',
        'foto',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function housekeeping()
    {
        return $this->hasOne(Housekeeping::class);
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    public function getReviewsCountAttribute()
    {
        return $this->reviews()->count();
    }

    public function getIsBookableAttribute()
    {
        if ($this->status !== 'kosong') {
            return false;
        }

        $hk = $this->housekeeping;
        if (!$hk) {
            return true;
        }

        return $hk->status === 'bersih';
    }

    public function getHousekeepingStatusTextAttribute()
    {
        if ($this->status !== 'kosong') {
            return 'Terisi';
        }

        $hk = $this->housekeeping;
        if (!$hk || $hk->status === 'bersih') {
            return 'Tersedia';
        }

        return match ($hk->status) {
            'kotor' => 'Kotor - Belum Siap',
            'sedang_dibersihkan' => 'Sedang Dibersihkan',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            default => 'Tersedia',
        };
    }
}
