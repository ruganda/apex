@props(['title', 'eyebrow' => null, 'lead' => null])
<div class="page-head reveal">
    <div>
        @if ($eyebrow)<div class="eyebrow mb-2">{{ $eyebrow }}</div>@endif
        <h1>{{ $title }}</h1>
        @if ($lead)<p>{{ $lead }}</p>@endif
        {{ $below ?? '' }}
    </div>
    @isset($actions)<div class="actions">{{ $actions }}</div>@endisset
</div>
