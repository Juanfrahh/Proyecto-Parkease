<?php

namespace Database\Seeders;

use App\Models\Parking;
use App\Models\ParkingSpot;
use Illuminate\Database\Seeder;

class ParkingSeeder extends Seeder
{
    public function run(): void
    {
        $parkings = [
            // Parkings de calle
            [
                'name' => 'Parking Ayuntamiento',
                'address' => 'Plaza Mayor 1, Madrid',
                'total_spots' => 20,
                'is_blue_zone' => false,
                'is_underground' => false,
                'floors' => 1,
                'price_per_hour' => null,
                'reservation_fee' => 0.50,
                'lat' => 40.4153,
                'lng' => -3.7074,
            ],
            [
                'name' => 'Zona Azul Gran Vía',
                'address' => 'Gran Vía 45, Madrid',
                'total_spots' => 15,
                'is_blue_zone' => true,
                'is_underground' => false,
                'floors' => 1,
                'price_per_hour' => 1.80,
                'reservation_fee' => 0.50,
                'lat' => 40.4200,
                'lng' => -3.7025,
            ],
            [
                'name' => 'Parking Retiro',
                'address' => 'Av. Menéndez Pelayo 5, Madrid',
                'total_spots' => 30,
                'is_blue_zone' => false,
                'is_underground' => false,
                'floors' => 1,
                'price_per_hour' => null,
                'reservation_fee' => 0.50,
                'lat' => 40.4138,
                'lng' => -3.6844,
            ],
            // Parkings subterráneos
            [
                'name' => 'Parking Subterráneo Mercadona',
                'address' => 'Calle Ejemplo 10, Madrid',
                'total_spots' => 60,
                'is_blue_zone' => false,
                'is_underground' => true,
                'floors' => 2,
                'price_per_hour' => null,
                'reservation_fee' => 0.50,
                'lat' => 40.4175,
                'lng' => -3.7050,
            ],
            [
                'name' => 'Parking Centro Comercial',
                'address' => 'Av. Centro Comercial 1, Madrid',
                'total_spots' => 80,
                'is_blue_zone' => false,
                'is_underground' => true,
                'floors' => 2,
                'price_per_hour' => null,
                'reservation_fee' => 0.50,
                'lat' => 40.4220,
                'lng' => -3.7000,
            ],
            [
                'name' => 'Parking Municipal Subterráneo',
                'address' => 'Plaza Central 5, Madrid',
                'total_spots' => 40,
                'is_blue_zone' => false,
                'is_underground' => true,
                'floors' => 2,
                'price_per_hour' => null,
                'reservation_fee' => 0.50,
                'lat' => 40.4160,
                'lng' => -3.7080,
            ],
        ];

        foreach ($parkings as $parkingData) {
            $totalSpots = $parkingData['total_spots'];
            $parking = Parking::create(array_merge($parkingData, [
                'available_spots' => $totalSpots
            ]));

            for ($i = 1; $i <= $totalSpots; $i++) {
                $isOccupied = rand(0, 2) === 0;
                ParkingSpot::create([
                    'parking_id' => $parking->id,
                    'spot_number' => 'P' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'is_occupied' => $isOccupied,
                    'last_updated' => now(),
                ]);
            }

            $parking->updateAvailableSpots();
        }
    }
}