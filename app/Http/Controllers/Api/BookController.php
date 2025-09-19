<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();

        return response()->json($books);
    }

    public function store(Request $request)
    {
        $book = Book::create($request->all());

        return response()->json(['message' => 'Book created successfully', 'book' => $book]);
    }

    public function show($id)
    {
        $book = Book::find($id);
        return response()->json(['message' => "Details of book with ID: $id", 'book' => $book]);
    }

    public function update(Request $request, $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => "Book with ID: $id not found"], 404);
        }

        $book->update($request->all());
        return response()->json(['message' => "Book with ID: $id updated successfully"]);
    }

    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => "Book with ID: $id not found"], 404);
        }

        $book->delete();
        return response()->json(['message' => "Book with ID: $id deleted successfully"]);
    }
}
