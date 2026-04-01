<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingSpot extends Model
{
    protected $fillable = [
        'parking_id', 'spot_number', 'is_occupied', 'last_updated'
    ];

    protected $casts = [
        'is_occupied' => 'boolean',
        'last_updated' => 'datetime',
    ];

    public function parking()
    {
        return $this->belongsTo(Parking::class);
    }
}