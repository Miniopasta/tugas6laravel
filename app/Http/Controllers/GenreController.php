<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GenreController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Genre::all(), 200);
    }

    public function show($id): JsonResponse
    {
        $genre = Genre::find($id);
        if (!$genre) return response()->json(['message' => 'Genre not found'], 404);
        return response()->json($genre, 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|unique:genres,slug',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $genre = Genre::create($validated);
        return response()->json($genre, 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $genre = Genre::find($id);
        if (!$genre) return response()->json(['message' => 'Genre not found'], 404);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:100',
            'slug' => 'sometimes|string|unique:genres,slug,' . $id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $genre->update($validated);
        return response()->json($genre, 200);
    }

    public function destroy($id): JsonResponse
    {
        $genre = Genre::find($id);
        if (!$genre) return response()->json(['message' => 'Genre not found'], 404);

        $genre->delete();
        return response()->json(['message' => 'Genre deleted successfully'], 200);
    }
}
