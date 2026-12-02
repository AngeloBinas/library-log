<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $borrowings = Borrowing::with('book')
            ->status($status)
            ->latest('borrowed_at')
            ->latest('id')
            ->get();

        return view('borrowings.index', compact('borrowings', 'status'));
    }

    public function create()
    {
        // only books that can actually be borrowed
        $books = Book::where('copies_available', '>', 0)->orderBy('title')->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id'            => ['required', 'exists:books,id'],
            'borrower_name'      => ['required', 'string', 'max:255'],
            'borrower_id_number' => ['required', 'string', 'max:50'],
            // Business Rule #2
            'due_date'           => ['required', 'date', 'after:today'],
        ]);

        $ok = DB::transaction(function () use ($data) {
            $book = Book::lockForUpdate()->findOrFail($data['book_id']);

            // Business Rule #1
            if ($book->copies_available < 1) {
                return false;
            }

            Borrowing::create($data + ['borrowed_at' => today()->toDateString()]);
            $book->decrement('copies_available');

            return true;
        });

        if (! $ok) {
            return back()->withInput()->withErrors([
                'book_id' => 'This book has no copies available right now.',
            ]);
        }

        return redirect()->route('borrowings.index')->with('success', 'Book borrowed successfully.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        // Business Rule #5
        if ($borrowing->returned_at !== null) {
            return redirect()->route('borrowings.index')->with('error', 'This book has already been returned.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update(['returned_at' => today()->toDateString()]);
            $borrowing->book->increment('copies_available');
        });

        return redirect()->route('borrowings.index')->with('success', 'Book returned successfully.');
    }
}
