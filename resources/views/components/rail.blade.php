@props(['order'])
@php
    $stages = \App\Enums\OrderStage::pipeline();
    $cur = $order->stage;
    $stageActs = $order->activities->where('type', 'stage')->sortBy('id');
    $whenFor = fn ($s) => $stageActs->last(fn ($a) => str_contains($a->body, 'to '.$s->label()))?->created_at;
@endphp
@if ($cur === \App\Enums\OrderStage::Cancelled)
    <div class="callout danger">This order was cancelled {{ $order->cancelled_at?->format('j M Y') }}.</div>
@else
<div class="rail" role="list" aria-label="Production stages">
    @foreach ($stages as $s)
        @php
            $state = $s->position() < $cur->position() ? 'done' : ($s === $cur ? ($cur === \App\Enums\OrderStage::Delivered ? 'done' : 'current') : '');
            $label = $s === \App\Enums\OrderStage::Design ? 'Order placed' : $s->label();
            $when = $s === \App\Enums\OrderStage::Design ? $order->created_at : ($state ? $whenFor($s) : null);
        @endphp
        <div class="step {{ $state }}" role="listitem" @if($s === $cur) aria-current="step" @endif>
            <div class="name">{{ $label }}</div>
            <div class="when">
                @if ($when) {{ $when->format('d M') }}
                @elseif ($s === \App\Enums\OrderStage::Delivered) due {{ $order->due_date->format('d M') }}
                @else — @endif
            </div>
        </div>
    @endforeach
</div>
@endif
