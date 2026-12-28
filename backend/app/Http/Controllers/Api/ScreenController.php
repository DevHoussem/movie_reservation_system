<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Screen;
use Illuminate\Http\Request;

class ScreenController extends Controller
{
    // Get all active screens
    public function index()
    {
        $screens = Screen::with('cinema')
            ->withCount('seats')
            ->where('is_active', true)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $screens
        ]);
    }

    // Get one screen with its seats
    public function show(string $id)
    {
        $screen = Screen::with(['cinema', 'seats'])
            ->where('is_active', true)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $screen
        ]);
    }

    // Create a screen
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cinema_id' => 'required|exists:cinemas,id',
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'is_active' => 'sometimes|boolean',
        ]);

        $screen = Screen::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Screen created successfully.',
            'data' => $screen
        ], 201);
    }

    // Update a screen
    public function update(Request $request, string $id)
    {
        $screen = Screen::findOrFail($id);

        $validated = $request->validate([
            'cinema_id' => 'sometimes|required|exists:cinemas,id',
            'name' => 'sometimes|required|string|max:255',
            'capacity' => 'sometimes|required|integer|min:1',
            'is_active' => 'sometimes|boolean',
        ]);

        $screen->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Screen updated successfully.',
            'data' => $screen
        ]);
    }

    // Delete a screen
    public function destroy(string $id)
    {
        $screen = Screen::findOrFail($id);

        if ($screen->showtimes()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete a screen that has showtimes.'
            ], 409);
        }

        $screen->delete();

        return response()->json([
            'success' => true,
            'message' => 'Screen deleted successfully.'
        ]);
    }
}
