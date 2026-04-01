<?php

namespace App\Console\Commands;

use App\Events\ParkingSpotUpdated;
use App\Models\Parking;
use App\Models\ParkingSpot;
use Illuminate\Console\Command;

class SimulateSensors extends Command
{
    protected $signature = 'sensors:simulate';
    protected $description = 'Simula el estado de las balizas de los parkings';

    public function handle()
    {
        $spots = ParkingSpot::all();

        foreach ($spots as $spot) {
            if (rand(1, 100) <= 20) {
                $spot->is_occupied = !$spot->is_occupied;
                $spot->last_updated = now();
                $spot->save();

                // Emitir evento en tiempo real
                broadcast(new ParkingSpotUpdated($spot));
            }
        }

        Parking::all()->each(fn($p) => $p->updateAvailableSpots());
        $this->info('✅ Sensores actualizados: ' . now());
    }
}