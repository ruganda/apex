<x-app-layout title="Schedule" :crumbs="['Operations', 'Schedule']">
    <x-page-head title="Production schedule" lead="Planned bench hours per craftsman, from each job's remaining estimate spread over its bench window.">
        <x-slot:actions>
            <a href="{{ route('schedule.index', ['from' => $from->subWeeks($weeks)->toDateString(), 'weeks' => $weeks]) }}" class="btn btn-line" aria-label="Earlier"><i class="fa-solid fa-chevron-left"></i></a>
            <a href="{{ route('schedule.index', ['weeks' => $weeks]) }}" class="btn btn-line">This week</a>
            <a href="{{ route('schedule.index', ['from' => $from->addWeeks($weeks)->toDateString(), 'weeks' => $weeks]) }}" class="btn btn-line" aria-label="Later"><i class="fa-solid fa-chevron-right"></i></a>
            <div class="segmented">@foreach ([1, 2, 4] as $w)<a class="btn {{ $weeks === $w ? 'on' : '' }}" href="{{ route('schedule.index', ['from' => $from->toDateString(), 'weeks' => $w]) }}">{{ $w }}w</a>@endforeach</div>
        </x-slot:actions>
    </x-page-head>

    <section class="panel mb-4 reveal d1">
        <div class="panel-head"><h2>Bench load</h2><span class="meta">{{ $from->format('j M') }} – {{ end($grid['dates'])->format('j M Y') }}</span>
            <div class="tail small-2 text-muted d-flex gap-3">
                <span><span class="d-inline-block align-middle me-1" style="width:10px;height:10px;border-radius:2px;background:var(--heat-1)"></span>light</span>
                <span><span class="d-inline-block align-middle me-1" style="width:10px;height:10px;border-radius:2px;background:var(--ink-2)"></span>full</span>
                <span><span class="d-inline-block align-middle me-1" style="width:10px;height:10px;border-radius:2px;background:var(--danger)"></span>over capacity</span>
            </div></div>
        <div class="panel-body table-responsive">
            <div class="capgrid" style="grid-template-columns:170px repeat({{ count($grid['dates']) }},minmax(26px,1fr));min-width:{{ 200 + count($grid['dates']) * 30 }}px">
                <div></div>
                @foreach ($grid['dates'] as $d)<div class="h {{ $d->isToday() ? 'fw-bold text-body' : '' }}" title="{{ $d->format('D j M') }}">{{ $d->format('D')[0] }}<br>{{ $d->format('j') }}</div>@endforeach
                @foreach ($grid['rows'] as $row)
                    <div class="who"><span class="avatar sm">{{ $row['user']->initials() }}</span><span class="text-truncate">{{ $row['user']->name }}<span class="d-block small-2 text-muted text-truncate">{{ $row['user']->team }}</span></span></div>
                    @foreach ($row['cells'] as $c)<div class="c" data-l="{{ $c['level'] }}" title="{{ $row['user']->name }} · {{ $c['date']->format('D j M') }} · {{ $c['hours'] }}h planned"></div>@endforeach
                @endforeach
            </div>
        </div>
    </section>

    <div class="row g-4">
        @if ($canAllocate)
        <div class="col-xl-6 reveal d2">
            <section class="panel">
                <div class="panel-head"><h2>Needs allocation</h2><span class="meta">{{ $unallocated->count() }} orders</span></div>
                @forelse ($unallocated as $o)
                    <form method="post" action="{{ route('orders.allocate', $o) }}" class="px-3 py-3 {{ $loop->last ? '' : 'border-bottom' }}">@csrf @method('patch')
                        <div class="d-flex mb-2"><div><a href="{{ route('orders.show', $o) }}" class="mono small">{{ $o->number }}</a> <span class="fw-medium ms-1">{{ $o->title }}</span><div class="text-muted small-2">{{ $o->client->name }} · {{ $o->bench_hours }}h · due {{ $o->due_date->format('j M') }}</div></div><x-stage :stage="$o->stage" class="ms-auto small" /></div>
                        <div class="row g-2">
                            <div class="col-sm-3"><select class="form-select form-select-sm" name="designer_id" aria-label="Designer"><option value="">Designer…</option>@foreach($designers as $d)<option value="{{ $d->id }}" @selected($o->designer_id === $d->id)>{{ $d->name }}</option>@endforeach</select></div>
                            <div class="col-sm-3"><select class="form-select form-select-sm" name="craftsman_id" aria-label="Craftsman"><option value="">Craftsman…</option>@foreach($craftsmen as $c)<option value="{{ $c->id }}" @selected($o->craftsman_id === $c->id)>{{ $c->name }}</option>@endforeach</select></div>
                            <div class="col-sm-2"><input type="date" class="form-control form-control-sm" name="production_start" aria-label="Start" value="{{ $o->production_start?->toDateString() }}"></div>
                            <div class="col-sm-2"><input type="date" class="form-control form-control-sm" name="production_end" aria-label="End" value="{{ $o->production_end?->toDateString() }}"></div>
                            <div class="col-sm-2"><button class="btn btn-line btn-sm w-100">Assign</button></div>
                        </div>
                    </form>
                @empty
                    <x-empty art="bench" title="Everyone is allocated" compact>Every open order has a designer and a craftsman. Nice work.</x-empty>
                @endforelse
            </section>
        </div>
        @endif
        <div class="{{ $canAllocate ? 'col-xl-6' : 'col-12' }} reveal d2">
            <section class="panel">
                <div class="panel-head"><h2>Allocated jobs</h2><span class="meta">{{ $allocated->count() }}</span></div>
                <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Order</th><th>Craftsman</th><th>Bench window</th><th class="t-right">Left</th><th class="t-right">Due</th></tr></thead>
                    <tbody>
                    @foreach ($allocated as $o)
                        <tr><td><a class="row-link mono" href="{{ route('orders.show', $o) }}">{{ $o->number }}</a><div class="small-2 text-muted">{{ $o->title }}</div></td>
                            <td>{{ $o->craftsman->name }}</td>
                            <td class="num small">{{ $o->production_start ? $o->production_start->format('j M').' – '.($o->production_end ?? $o->due_date)->format('j M') : 'Not set' }}</td>
                            <td class="t-right num">{{ round($o->remainingHours()) }}h</td>
                            <td class="t-right num {{ $o->isLate() ? 'text-danger' : '' }}">{{ $o->due_date->format('j M') }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
