@php use App\Enums\OrderStage; $u = auth()->user(); @endphp
<x-app-layout :title="$scope === 'mine' ? 'My bench' : 'Workshop'" :crumbs="['Operations', $scope === 'mine' ? 'My bench' : 'Workshop']">
    <x-page-head :eyebrow="$scope === 'mine' ? trim(($u->team ? $u->team.' · ' : '').$u->name) : 'All benches'" :title="$scope === 'mine' ? 'My bench' : 'Workshop'"
        lead="Drag a job to the next column, or open it for the drawing, specification and hours.">
        <x-slot:actions>
            @if ($u->can('production.log-hours'))
            <div class="text-end me-3">
                <div class="small-2 text-muted">This week</div>
                @php($pct = $capacity ? round($weekHours / $capacity * 100) : 0)
                <div class="load" style="width:200px"><div class="bar {{ $pct > 100 ? 'over' : ($pct > 85 ? 'hi' : '') }}"><span style="width:{{ min(100, $pct) }}%"></span></div><span class="pct">{{ rtrim(rtrim(number_format($weekHours, 1), '0'), '.') }}h</span></div>
            </div>
            @endif
            @if ($canSeeAll)
                <div class="segmented"><a href="{{ route('workshop.index', ['view' => 'mine']) }}" class="btn {{ $scope === 'mine' ? 'on' : '' }}">Mine</a><a href="{{ route('workshop.index') }}" class="btn {{ $scope === 'all' ? 'on' : '' }}">Whole workshop</a></div>
            @endif
        </x-slot:actions>
    </x-page-head>

    <div class="board reveal d1" id="board" style="grid-template-columns:repeat({{ $lanes->count() }},minmax(230px,1fr))" data-transitions='@json($transitions)'>
        @foreach ($lanes as $lane)
            <div class="lane" data-stage="{{ $lane['stage']->value }}" data-label="{{ $lane['stage']->label() }}">
                <div class="lane-head"><span class="status {{ $lane['stage']->css() }}">{{ $lane['stage'] === OrderStage::DesignApproved ? 'To start' : $lane['stage']->label() }}</span><span class="n ms-auto">{{ $lane['orders']->count() }}</span></div>
                @forelse ($lane['orders'] as $o)
                    <article class="job {{ $o->isLate() ? 'flag' : '' }}" draggable="{{ count($transitions[$o->id]) ? 'true' : 'false' }}" data-id="{{ $o->id }}" data-url="{{ route('orders.stage', $o) }}" data-number="{{ $o->number }}">
                        <x-glyph :kind="\App\Support\Craft::glyphFor($o)" />
                        <div class="ref">{{ $o->number }}</div>
                        <a class="ttl d-block stretched" href="{{ route('orders.show', $o) }}">{{ $o->title }}</a>
                        <div class="text-muted small-2">{{ $o->client->name }}@if($scope === 'all' && $o->craftsman) · {{ $o->craftsman->name }}@endif
                            @if ($o->revisions->first()) · rev {{ $o->revisions->first()->revision }} {{ strtolower($o->revisions->first()->status->label()) }}@endif</div>
                        @if (in_array($o->stage, [OrderStage::InProduction, OrderStage::QualityCheck]))
                            <div class="load mt-2"><div class="bar {{ $o->isLate() ? 'hi' : '' }}"><span style="width:{{ $o->progressPercent() }}%"></span></div><span class="pct">{{ $o->progressPercent() }}%</span></div>
                        @endif
                        @if ($o->reservations->isNotEmpty())
                            <div class="swatches mt-2" title="Materials">@foreach ($o->reservations->pluck('material')->unique('id')->take(6) as $m)<x-swatch :name="$m->name" />@endforeach</div>
                        @endif
                        <div class="foot"><span class="due {{ $o->isLate() || $o->isDueSoon() ? 'late' : '' }}"><i class="fa-regular fa-clock me-1"></i>Due {{ $o->due_date->format('j M') }}</span>
                            <span class="ms-auto">{{ in_array($o->stage, [OrderStage::Design, OrderStage::DesignApproved]) ? 'est. '.$o->bench_hours.'h' : rtrim(rtrim(number_format($o->loggedHours(), 1), '0'), '.').' / '.$o->bench_hours.'h' }}</span></div>
                    </article>
                @empty
                    <div class="text-muted small-2 px-2 py-3">Nothing here.</div>
                @endforelse
            </div>
        @endforeach
    </div>
    <p class="text-muted small-2 mt-3">You can only move jobs to stages your role allows. Drops that are not allowed snap back.</p>
</x-app-layout>
