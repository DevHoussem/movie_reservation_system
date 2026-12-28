<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $genres = Genre::withCount('movies')->get();
        return response()->json([
            'success' => true,
            'data' => $genres
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
            'name' => 'required|string|max:255|unique:genres,name',
        ]);
        $genre = Genre::create($validated);
        return response()->json([
            'success' => true,
            'message' => 'Genre created successfully.',
            'data' => $genre
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $genre = Genre::with('movies')->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $genre
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $genre = Genre::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:genres,name,' . $genre->id,
        ]);
        $genre->update($validated);
        return response()->json([
            'success' => true,
            'message' => 'Genre updated successfully.',
            'data' => $genre
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $genre = Genre::findOrFail($id);

        $genre->delete();

        return response()->json([
            'success' => true,
            'message' => 'Genre deleted successfully.'
        ]);
      }
}

