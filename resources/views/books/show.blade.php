@extends('layouts.app')
@section('title', $book->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">{{ $book->title }}</h2>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">← Back to Books</a>
</div>

<div class="card shadow-sm mb-4"><div class="card-body">
    <dl class="row mb-0">
        <dt class="col-sm-3">Author</dt><dd class="col-sm-9">{{ $book->author }}</dd>
        <dt class="col-sm-3">ISBN</dt><dd class="col-sm-9">{{ $book->isbn }}</dd>
        <dt class="col-sm-3">Category</dt><dd class="col-sm-9">{{ $book->category ?? '—' }}</dd>
        <dt class="col-sm-3">Copies Available</dt><dd class="col-sm-9">{{ $book->copies_available }}</dd>
    </dl>
</div></div>

<h4>Borrowing History</h4>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Borrower</th><th>ID Number</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse ($borrowings as $b)
                <tr class="{{ $b->status === 'Overdue' ? 'table-danger' : '' }}">
                    <td>{{ $b->borrower_name }}</td>
                    <td>{{ $b->borrower_id_number }}</td>
                    <td>{{ $b->borrowed_at->format('M d, Y') }}</td>
                    <td>{{ $b->due_date->format('M d, Y') }}</td>
                    <td>{{ $b->returned_at?->format('M d, Y') ?? '—' }}</td>
                    <td>@include('borrowings._status', ['status' => $b->status])</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">This book has never been borrowed.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
