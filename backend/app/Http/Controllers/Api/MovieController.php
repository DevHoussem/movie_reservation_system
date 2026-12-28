<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::with('genres')->where('is_active', true)->get();
        return response()->json([
            'success' => true,
            'data' => $movies,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'release_date' => 'nullable|date',
            'poster' => 'nullable|string',
            'language' => 'nullable|string|max:100',
            'age_rating' => 'nullable|string|max:20',
            'is_active' => 'sometimes|boolean',
        ]);

        $movie = Movie::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Movie created successfully.',
            'data' => $movie
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $movie = Movie::with(['genres', 'showtimes'])
            ->where('is_active', true)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $movie
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $movie = Movie::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'sometimes|required|integer|min:1',
            'release_date' => 'nullable|date',
            'poster' => 'nullable|string',
            'language' => 'nullable|string|max:100',
            'age_rating' => 'nullable|string|max:20',
            'is_active' => 'sometimes|boolean',
        ]);

        $movie->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Movie updated successfully.',
            'data' => $movie
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $movie = Movie::findOrFail($id);

        if ($movie->showtimes()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete a movie that has showtimes.'
            ], 409);
        }

        $movie->delete();

        return response()->json([
            'success' => true,
            'message' => 'Movie deleted successfully.'
        ]);
    }
}
