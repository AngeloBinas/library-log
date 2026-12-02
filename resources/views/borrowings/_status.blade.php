@php
    $class = ['Borrowed' => 'text-bg-primary', 'Overdue' => 'text-bg-danger', 'Returned' => 'text-bg-success'][$status];
@endphp
<span class="badge {{ $class }}">{{ $status }}</span>
