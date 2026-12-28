<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use Illuminate\Http\Request;

class CinemaController extends Controller
{
    // Get all active cinemas
    public function index()
    {
        $cinemas = Cinema::withCount('screens')
            ->where('is_active', true)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $cinemas
        ]);
    }

    // Get one cinema with its screens
    public function show(string $id)
    {
        $cinema = Cinema::with('screens')
            ->where('is_active', true)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $cinema
        ]);
    }

    // Create a cinema
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'is_active' => 'sometimes|boolean',
        ]);

        $cinema = Cinema::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cinema created successfully.',
            'data' => $cinema
        ], 201);
    }

    // Update a cinema
    public function update(Request $request, string $id)
    {
        $cinema = Cinema::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'address' => 'sometimes|required|string|max:255',
            'city' => 'sometimes|required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'is_active' => 'sometimes|boolean',
        ]);

        $cinema->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cinema updated successfully.',
            'data' => $cinema
        ]);
    }

    // Delete a cinema
    public function destroy(string $id)
    {
        $cinema = Cinema::findOrFail($id);

        if ($cinema->screens()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete a cinema that has screens.'
            ], 409);
        }

        $cinema->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cinema deleted successfully.'
        ]);
    }
}
