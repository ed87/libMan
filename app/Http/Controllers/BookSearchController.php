<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookSearchController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('query');

        // Query the database matching Title, Author, or ISBN
        $books = Book::when($search, function ($query) use ($search) {
            $query->where('title', 'LIKE', '%' . $search . '%')
                  ->orWhere('author', 'LIKE', '%' . $search . '%')
                  ->orWhere('isbn', 'LIKE', '%' . $search . '%');
        })->get();

        return view('admin.books.search', compact('books', 'search'));
    }
}