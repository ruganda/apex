@props(['disabled' => false, 'name' => null])
<input @disabled($disabled) @if($name) name="{{ $name }}" @endif {{ $attributes->merge(['class' => 'form-control'.($name && $errors->has($name) ? ' is-invalid' : '')]) }}>
