<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'booking_code',
        'route_name',
        'route_id',
        'hiking_date',
        'leader_name',
        'leader_id_number',
        'leader_phone',
        'leader_email',
        'total_people',
        'price_per_person',
        'total_price',
        'status',
    ];

    public function members()
    {
        return $this->hasMany(Member::class);
    }
}