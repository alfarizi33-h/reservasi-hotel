<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'assigned_to',
        'subject',
        'message',
        'reply_message',
        'replied_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-700 rounded-full">Menunggu</span>',
            'read' => '<span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-700 rounded-full">Dibaca</span>',
            'replied' => '<span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">Dibalas</span>',
            'closed' => '<span class="px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-700 rounded-full">Selesai</span>',
            default => '',
        };
    }
}
