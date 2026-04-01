<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Parking;
use App\Models\ParkingSpot;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function stats()
    {
        $premiumUsers = User::where('is_premium', true)->count();
        $premiumRevenue = $premiumUsers * 4.99;
        $reservationRevenue = Reservation::sum('total_price');

        return response()->json([
            'total_users' => User::count(),
            'premium_users' => $premiumUsers,
            'total_parkings' => Parking::count(),
            'total_reservations' => Reservation::count(),
            'total_spots' => Parking::sum('total_spots'),
            'available_spots' => Parking::sum('available_spots'),
            'revenue' => round($premiumRevenue + $reservationRevenue, 2),
        ]);
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->get()->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_premium' => $user->is_premium,
                'is_admin' => $user->is_admin,
                'created_at' => $user->created_at,
            ];
        });
        return response()->json($users);
    }

    public function toggleUserPremium(User $user)
    {
        $user->is_premium = !$user->is_premium;
        $user->save();
        return response()->json([
            'id' => $user->id,
            'is_premium' => $user->is_premium,
        ]);
    }

    public function deleteUser(User $user)
    {
        $user->tokens()->delete();
        $user->delete();
        return response()->json(['message' => 'Usuario eliminado']);
    }

    public function parkings()
    {
        $parkings = Parking::all()->map(function ($parking) {
            return [
                'id' => $parking->id,
                'name' => $parking->name,
                'address' => $parking->address,
                'total_spots' => $parking->total_spots,
                'available_spots' => $parking->available_spots,
                'is_blue_zone' => $parking->is_blue_zone,
                'price_per_hour' => $parking->price_per_hour,
                'reservation_fee' => $parking->reservation_fee,
                'lat' => $parking->lat,
                'lng' => $parking->lng,
            ];
        });
        return response()->json($parkings);
    }

    public function storePark(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'address' => 'required|string',
            'total_spots' => 'required|integer|min:1',
            'is_blue_zone' => 'boolean',
            'price_per_hour' => 'nullable|numeric',
            'reservation_fee' => 'required|numeric',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $parking = Parking::create([
            'name' => $request->name,
            'address' => $request->address,
            'total_spots' => $request->total_spots,
            'available_spots' => $request->total_spots,
            'is_blue_zone' => $request->is_blue_zone ?? false,
            'price_per_hour' => $request->price_per_hour,
            'reservation_fee' => $request->reservation_fee,
            'lat' => $request->lat,
            'lng' => $request->lng,
        ]);

        for ($i = 1; $i <= $request->total_spots; $i++) {
            ParkingSpot::create([
                'parking_id' => $parking->id,
                'spot_number' => 'P' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'is_occupied' => false,
                'last_updated' => now(),
            ]);
        }

        return response()->json($parking, 201);
    }

    public function deletePark(Parking $parking)
    {
        $parking->delete();
        return response()->json(['message' => 'Parking eliminado']);
    }

    public function reservations()
    {
        $reservations = Reservation::with(['user', 'parking'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    'id' => $r->id,
                    'type' => $r->type,
                    'date' => $r->date,
                    'start_time' => $r->start_time,
                    'end_time' => $r->end_time,
                    'total_price' => $r->total_price,
                    'status' => $r->status,
                    'user' => $r->user ? ['id' => $r->user->id, 'name' => $r->user->name] : null,
                    'parking' => $r->parking ? ['id' => $r->parking->id, 'name' => $r->parking->name] : null,
                ];
            });
        return response()->json($reservations);
    }

    public function deleteReservation(Reservation $reservation)
    {
        $reservation->delete();
        return response()->json(['message' => 'Reserva eliminada']);
    }
}