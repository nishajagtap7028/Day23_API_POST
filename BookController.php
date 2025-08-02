<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        return response()->json(Book::all(), 200);
    }

    // POST: Add new book
    public function store(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|integer|min:1000|max:9999',
        ]);

        // Create book
        $book = Book::create($validated);

        // Return response
        return response()->json([
            'message' => 'Book added successfully.',
            'data' => $book
        ], 201);
    }
}
