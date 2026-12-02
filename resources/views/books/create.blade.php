@extends('layouts.app')
@section('title', 'Add Book')

@section('content')
<h2 class="mb-3">Add a Book</h2>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        @include('books._form', ['submit' => 'Save Book'])
    </form>
</div></div>
@endsection
