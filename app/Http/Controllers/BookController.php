<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        $books = Book::with(['genre', 'author'])->get();
        return response()->json($books, 200);
    }

    public function show($id): JsonResponse
    {
        $book = Book::with(['genre', 'author'])->find($id);
        if (!$book) return response()->json(['message' => 'Book not found'], 404);
        return response()->json($book, 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'published_year' => 'nullable|digits:4|integer',
            'genre_id' => 'required|exists:genres,id',
            'author_id' => 'required|exists:authors,id',
        ]);

        $book = Book::create($validated);
        return response()->json($book, 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $book = Book::find($id);
        if (!$book) return response()->json(['message' => 'Book not found'], 404);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:200',
            'description' => 'nullable|string',
            'published_year' => 'nullable|digits:4|integer',
            'genre_id' => 'sometimes|exists:genres,id',
            'author_id' => 'sometimes|exists:authors,id',
        ]);

        $book->update($validated);
        return response()->json($book, 200);
    }

    public function destroy($id): JsonResponse
    {
        $book = Book::find($id);
        if (!$book) return response()->json(['message' => 'Book not found'], 404);

        $book->delete();
        return response()->json(['message' => 'Book deleted successfully'], 200);
    }
}
