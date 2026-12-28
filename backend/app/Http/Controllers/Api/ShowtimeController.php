<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShowtimeController extends Controller
{
    // Get all scheduled showtimes
    public function index()
    {
        $showtimes = Showtime::with([
            'movie',
            'screen.cinema'
        ])
        ->where('status', 'scheduled')
        ->orderBy('starts_at')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $showtimes
        ]);
    }

    // Get one showtime
    public function show(string $id)
    {
        $showtime = Showtime::with([
            'movie',
            'screen.cinema',
            'screen.seats'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $showtime
        ]);
    }

    // Create a showtime
    public function store(Request $request)
    {
        $validated = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'screen_id' => 'required|exists:screens,id',
            'starts_at' => 'required|date|after:now',
            'ends_at' => 'required|date|after:starts_at',
            'price' => 'required|numeric|min:0',
            'status' => [
                'sometimes',
                Rule::in(['scheduled', 'cancelled', 'completed'])
            ],
        ]);

        $showtime = Showtime::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Showtime created successfully.',
            'data' => $showtime
        ], 201);
    }

    // Update a showtime
    public function update(Request $request, string $id)
    {
        $showtime = Showtime::findOrFail($id);

        $validated = $request->validate([
            'movie_id' => 'sometimes|required|exists:movies,id',
            'screen_id' => 'sometimes|required|exists:screens,id',
            'starts_at' => 'sometimes|required|date',
            'ends_at' => 'sometimes|required|date|after:starts_at',
            'price' => 'sometimes|required|numeric|min:0',
            'status' => [
                'sometimes',
                Rule::in(['scheduled', 'cancelled', 'completed'])
            ],
        ]);

        $showtime->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Showtime updated successfully.',
            'data' => $showtime
        ]);
    }

    // Delete a showtime
    public function destroy(string $id)
    {
        $showtime = Showtime::findOrFail($id);

        if ($showtime->reservations()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete a showtime that has reservations.'
            ], 409);
        }

        $showtime->delete();

        return response()->json([
            'success' => true,
            'message' => 'Showtime deleted successfully.'
        ]);
    }
}
