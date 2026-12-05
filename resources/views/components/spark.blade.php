{{-- Inline sparkline: a soft area under a line, with the latest point marked. --}}
@props(['values' => [], 'label' => ''])
@php
    $vals = array_values($values);
    $n = count($vals);
    $w = 120; $h = 30; $pad = 3;
    $max = max(1, ...($vals ?: [0]));
    $pts = collect($vals)->map(fn ($v, $i) => [
        round($n > 1 ? $i / ($n - 1) * $w : $w, 1),
        round($h - $pad - ($v / $max) * ($h - 2 * $pad), 1),
    ]);
    $line = $pts->map(fn ($p) => $p[0].','.$p[1])->implode(' ');
    $last = $pts->last();
    $gid = 'sg'.substr(md5($label.$line), 0, 6);
@endphp
@if ($n > 1)
<svg {{ $attributes->merge(['class' => 'spark']) }} viewBox="0 0 {{ $w }} {{ $h }}" role="img" aria-label="{{ $label }}">
    <title>{{ $label }}</title>
    <defs><linearGradient id="{{ $gid }}" x1="0" x2="0" y1="0" y2="1"><stop offset="0" style="stop-color:var(--accent);stop-opacity:.28"/><stop offset="1" style="stop-color:var(--accent);stop-opacity:0"/></linearGradient></defs>
    <polygon points="0,{{ $h }} {{ $line }} {{ $w }},{{ $h }}" fill="url(#{{ $gid }})"/>
    <polyline points="{{ $line }}" class="spark-line" vector-effect="non-scaling-stroke"/>
    <circle cx="{{ $last[0] }}" cy="{{ $last[1] }}" r="2.5" class="spark-dot" vector-effect="non-scaling-stroke"/>
</svg>
@endif
