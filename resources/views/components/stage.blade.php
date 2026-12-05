@props(['stage'])
<span {{ $attributes->merge(['class' => 'status '.$stage->css()]) }}>{{ $stage->label() }}</span>
