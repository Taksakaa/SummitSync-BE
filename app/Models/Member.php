<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'booking_id',
        'name',
        'id_number',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}