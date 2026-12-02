@extends('layouts.app')
@section('title', 'Books')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Books</h2>
    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Add Book</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th><th>Author</th><th>Category</th>
                    <th class="text-center">Copies Available</th><th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category ?? '—' }}</td>
                    <td class="text-center">
                        <span class="badge {{ $book->copies_available > 0 ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $book->copies_available }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-secondary">View</a>
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this book?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No books yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
