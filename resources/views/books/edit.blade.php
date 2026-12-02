@extends('layouts.app')
@section('title', 'Edit Book')

@section('content')
<h2 class="mb-3">Edit Book</h2>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')
        @include('books._form', ['submit' => 'Update Book'])
    </form>
</div></div>
@endsection
