@props(['messages'])
@if ($messages)
    @foreach ((array) $messages as $message)
        <div {{ $attributes->merge(['class' => 'field-error']) }}>{{ $message }}</div>
    @endforeach
@endif
