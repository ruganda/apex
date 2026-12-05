@props(['status'])
@if ($status)
    <div {{ $attributes->merge(['class' => 'callout ok']) }} role="status">{{ $status }}</div>
@endif
