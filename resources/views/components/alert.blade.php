@props(['type' => 'success'])

@php
    $styles = [
        'success' => 'border-[#b9dfc4] bg-success-bg text-success',
        'error' => 'border-[#f1b8b1] bg-danger-bg text-danger',
    ];
@endphp

@if(session($type))
    <div class="mb-4 rounded-lg border px-4 py-3 {{ $styles[$type] ?? 'border-transparent' }}">
        {{ session($type) }}
    </div>
@endif