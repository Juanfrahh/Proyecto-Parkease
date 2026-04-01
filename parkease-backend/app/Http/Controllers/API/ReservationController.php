<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $reservations = Reservation::with('parking')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($reservations);
    }

    public function store(Request $request)
    {
        $request->validate([
            'parking_id' => 'required|exists:parkings,id',
            'type' => 'required|in:punctual,recurring',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        if ($request->type === 'recurring' && !$request->user()->is_premium) {
            return response()->json(['message' => 'Necesitas Premium para reservas recurrentes'], 403);
        }

        $reservation = Reservation::create([
            'user_id' => $request->user()->id,
            'parking_id' => $request->parking_id,
            'type' => $request->type,
            'date' => $request->date,
            'days' => $request->days,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return response()->json($reservation->load('parking'), 201);
    }

    public function destroy(Request $request, $id)
    {
        $reservation = Reservation::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $reservation->delete();

        return response()->json(['message' => 'Reserva cancelada']);
    }
}