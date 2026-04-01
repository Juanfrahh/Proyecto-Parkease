<?php

namespace App\Events;

use App\Models\ParkingSpot;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ParkingSpotUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public ParkingSpot $spot) {}

    public function broadcastOn(): Channel
    {
        return new Channel('parking.' . $this->spot->parking_id);
    }

    public function broadcastWith(): array
    {
        return [
            'spot_id' => $this->spot->id,
            'spot_number' => $this->spot->spot_number,
            'is_occupied' => $this->spot->is_occupied,
            'parking_id' => $this->spot->parking_id,
        ];
    }
}