<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::orderBy('title')->get();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        Book::create($this->validated($request));

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }

    public function show(Book $book)
    {
        $borrowings = $book->borrowings()->latest('borrowed_at')->get();

        return view('books.show', compact('book', 'borrowings'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $book->update($this->validated($request, $book));

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        // Business Rule #4
        if ($book->hasUnreturnedBorrowings()) {
            return redirect()->route('books.index')
                ->with('error', 'Cannot delete "' . $book->title . '" — it still has unreturned borrowings.');
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        return $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'author'           => ['required', 'string', 'max:255'],
            // Business Rule #3
            'isbn'             => ['required', 'string', 'max:30', Rule::unique('books', 'isbn')->ignore($book?->id)],
            'category'         => ['nullable', 'string', 'max:100'],
            'copies_available' => ['required', 'integer', 'min:0'],
        ]);
    }
}
