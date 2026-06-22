<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function create()
    {
        return view('cataloguer.books.create');
    }

    public function store(Request $request)
    {
        // 1. Validate Input (Exception Flow 2a & 2b / Business Rule BR-1.1)
        $request->validate([
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'isbn'             => 'required|string|digits:13', // Enforces exactly 13 numeric digits
            'publication_year' => 'required|integer|digits:4|max:' . date('Y'),
            'publisher'        => 'nullable|string|max:255',
            'edition'          => 'nullable|string|max:255',
            'category'         => 'nullable|string|max:255',
            'cover_image'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'number_of_copies' => 'required|integer|min:1',
        ], [
            'isbn.digits' => 'The ISBN must be exactly a 13-digit number.',
        ]);

        // **IMAGE HANDLING LOGIC**
        $coverImageName = null;
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            
            // Name the image after the unique ISBN number (e.g., 9781234567890.jpg)
            $coverImageName = $request->isbn . '.' . $file->getClientOriginalExtension();
            
            // Move it into the public folder directory
            $file->move(public_path('images/covers'), $coverImageName);
        }

        // 2. Alternative Flow 1a: Check if the book already exists by ISBN
        $existingBook = Book::where('isbn', $request->isbn)->first();

        if ($existingBook) {
            // Update physical copies count instead of making a duplicate row
            $existingBook->increment('number_of_copies', $request->number_of_copies);
            
            // If the existing record doesn't have a cover image yet, attach this new one
            if (!$existingBook->cover_image && $coverImageName) {
                $existingBook->update(['cover_image' => $coverImageName]);
            }
            
            return redirect()
                ->route('cataloguer.dashboard')
                ->with('success', "Existing book record found! Added {$request->number_of_copies} new copies to '{$existingBook->title}'.");
        }

        // 3. Basic Flow: Create a brand new catalog record
        Book::create([
            'title'            => $request->title,
            'author'           => $request->author,
            'isbn'             => $request->isbn,
            'publication_year' => $request->publication_year,
            'publisher'        => $request->publisher,
            'edition'          => $request->edition,
            'category'         => $request->category,
            'cover_image'      => $coverImageName, // <-- SAVES FILENAME TO DATABASE
            'number_of_copies' => $request->number_of_copies,
        ]);

        return redirect()
            ->route('cataloguer.dashboard')
            ->with('success', "Book Added Successfully! Added {$request->number_of_copies} copies of '{$request->title}' to the catalog.");
    }
}