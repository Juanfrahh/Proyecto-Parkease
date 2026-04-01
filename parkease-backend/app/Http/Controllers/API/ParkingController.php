<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Parking;
use App\Models\ParkingSpot;
use Illuminate\Http\Request;

class ParkingController extends Controller
{
    public function index(Request $request)
    {
        $query = Parking::withCount([
            'spots as free_spots_count' => fn($q) => $q->where('is_occupied', false)
        ]);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%$search%")
                  ->orWhere('address', 'like', "%$search%");
        }

        return response()->json($query->get());
    }

    public function show($id)
    {
        $parking = Parking::with('spots')->findOrFail($id);
        return response()->json($parking);
    }

    public function spots($id)
    {
        $spots = ParkingSpot::where('parking_id', $id)
            ->orderBy('spot_number')
            ->get();
        return response()->json($spots);
    }

    public function updateSpot(Request $request, $id)
    {
        $spot = ParkingSpot::findOrFail($id);
        $spot->is_occupied = $request->is_occupied;
        $spot->last_updated = now();
        $spot->save();

        $spot->parking->updateAvailableSpots();

        return response()->json($spot);
    }
}