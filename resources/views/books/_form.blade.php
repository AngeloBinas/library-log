@php
    $fields = [
        'title'            => ['Title', 'text'],
        'author'           => ['Author', 'text'],
        'isbn'             => ['ISBN', 'text'],
        'category'         => ['Category (e.g., Fiction, Science, IT)', 'text'],
        'copies_available' => ['Copies Available', 'number'],
    ];
    $default = fn ($name) => isset($book) ? $book->{$name} : ($name === 'copies_available' ? 1 : '');
@endphp

@foreach ($fields as $name => [$label, $type])
    <div class="mb-3">
        <label for="{{ $name }}" class="form-label">{{ $label }}</label>
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
               @if($type === 'number') min="0" @endif
               value="{{ old($name, $default($name)) }}"
               class="form-control @error($name) is-invalid @enderror">
        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endforeach

<button class="btn btn-primary">{{ $submit }}</button>
<a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
