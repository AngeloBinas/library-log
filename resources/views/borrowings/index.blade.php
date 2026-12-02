@extends('layouts.app')
@section('title', 'Borrowing Log')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Borrowing Log</h2>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">+ Borrow a Book</a>
</div>

<div class="btn-group mb-3">
    @foreach (['all' => 'All', 'borrowed' => 'Borrowed', 'overdue' => 'Overdue', 'returned' => 'Returned'] as $key => $label)
        <a href="{{ route('borrowings.index', ['status' => $key]) }}"
           class="btn btn-outline-secondary {{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Book</th><th>Borrower</th><th>Borrowed</th><th>Due</th><th>Status</th><th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($borrowings as $b)
                <tr class="{{ $b->status === 'Overdue' ? 'table-danger' : '' }}">
                    <td><a href="{{ route('books.show', $b->book) }}">{{ $b->book->title }}</a></td>
                    <td>{{ $b->borrower_name }} <small class="text-muted">({{ $b->borrower_id_number }})</small></td>
                    <td>{{ $b->borrowed_at->format('M d, Y') }}</td>
                    <td>{{ $b->due_date->format('M d, Y') }}</td>
                    <td>@include('borrowings._status', ['status' => $b->status])</td>
                    <td class="text-end">
                        @if ($b->returned_at === null)
                            <form action="{{ route('borrowings.return', $b) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-success">Return</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No records found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
