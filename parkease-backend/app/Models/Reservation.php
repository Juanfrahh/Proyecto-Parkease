<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'user_id', 'parking_id', 'parking_spot_id', 'type',
        'date', 'days', 'start_time', 'end_time', 'total_price', 'status'
    ];

    protected $casts = [
        'days' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parking()
    {
        return $this->belongsTo(Parking::class);
    }

    public function spot()
    {
        return $this->belongsTo(ParkingSpot::class, 'parking_spot_id');
    }
}