<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RouteQuota extends Model
{
    protected $fillable = [
        'route_id',
        'date',
        'max_quota',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Hitung sisa kuota berdasarkan booking CONFIRMED
    public function getRemainingAttribute(): int
    {
        $booked = Booking::where('route_id', $this->route_id)
            ->where('hiking_date', $this->date)
            ->where('status', 'CONFIRMED')
            ->sum('total_people');

        return max(0, $this->max_quota - $booked);
    }
}