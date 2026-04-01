<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parking extends Model
{
    protected $fillable = [
        'name', 'address', 'total_spots', 'available_spots',
        'is_blue_zone', 'is_underground', 'floors',
        'price_per_hour', 'reservation_fee', 'lat', 'lng'
    ];

    protected $casts = [
        'is_blue_zone' => 'boolean',
        'is_underground' => 'boolean',
    ];

    public function spots()
    {
        return $this->hasMany(ParkingSpot::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function updateAvailableSpots()
    {
        $this->available_spots = $this->spots()->where('is_occupied', false)->count();
        $this->save();
    }

    
}