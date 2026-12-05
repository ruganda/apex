@php use App\Support\Money; use App\Enums\OrderStage; @endphp
<x-app-layout title="Dashboard" :crumbs="['Overview', 'Dashboard']">
    <x-page-head :eyebrow="now()->format('l, j F Y')" :title="(now()->hour < 12 ? 'Good morning' : (now()->hour < 17 ? 'Good afternoon' : 'Good evening')).', '.auth()->user()->firstName()"
        :lead="$dueSoon->count().' open '.\Illuminate\Support\Str::plural('order', $dueSoon->count()).' due in the next 7 days.'.($overloaded->isNotEmpty() ? ' Over capacity this week: '.$overloaded->implode(', ').'.' : '')">
        <x-slot:actions>
            @can('reports.view')
                <a href="{{ route('reports.index') }}" class="btn btn-line"><i class="fa-solid fa-arrow-down me-2"></i>Export</a>
            @endcan
            @can('create', App\Models\Order::class)
                <a href="{{ route('orders.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>New order</a>
            @endcan
        </x-slot:actions>
    </x-page-head>

    <section class="kpis mb-4 reveal d1">
        <div class="kpi">
            <div class="label">Booked this month</div>
            <x-spark :values="$bookedWeekly" label="Value booked per week, last 12 weeks" />
            <div class="value"><span class="unit ms-0 me-1">UGX</span>{{ Money::short($bookedThisMonth) }}</div>
            <div class="delta">
                @if (! is_null($bookedDelta))<span class="{{ $bookedDelta >= 0 ? 'up' : 'down' }}">{{ $bookedDelta >= 0 ? '+' : '' }}{{ $bookedDelta }}%</span> vs. same days last month
                @else No bookings last month to compare @endif
            </div>
        </div>
        <div class="kpi">
            <div class="label">Open orders</div>
            <x-spark :values="$ordersWeekly" label="Orders placed per week, last 12 weeks" />
            <div class="value">{{ $openCount }}</div>
            <div class="delta">{{ $awaitingDesign }} awaiting design sign-off</div>
        </div>
        <div class="kpi {{ $showFinance && $overdueCount ? 'attn attn-danger' : '' }}">
            <div class="label">Outstanding balances</div>
            @if ($showFinance)
                <div class="value"><span class="unit ms-0 me-1">UGX</span>{{ Money::short($outstanding) }}</div>
                <div class="delta">@if ($overdueCount)<span class="down">UGX {{ Money::short($overdueAmount) }}</span> past due across {{ $overdueCount }} {{ \Illuminate\Support\Str::plural('invoice', $overdueCount) }}@else Nothing past due @endif</div>
            @else
                <div class="value text-muted">—</div><div class="delta">Finance only</div>
            @endif
        </div>
        @php($loadPct = $workloadCapacity ? round($workloadHours / $workloadCapacity * 100) : 0)
        <div class="kpi {{ $loadPct > 100 ? 'attn attn-warn' : '' }}">
            <div class="label">Workshop load · this week</div>
            <div class="value">{{ $loadPct }}<span class="unit">%</span></div>
            <div class="delta">{{ number_format($workloadHours) }} of {{ number_format($workloadCapacity) }} bench hours booked</div>
        </div>
    </section>

    <div class="row g-4 mb-4">
        <div class="col-xl-8 reveal d2">
            <section class="panel h-100">
                <div class="panel-head"><h2>Revenue collected</h2><span class="meta">{{ now()->year }}, by month · UGX millions</span></div>
                <div class="panel-body pb-2 position-relative">
                    @php($ytd = array_sum($monthly)) @php($best = max($monthly)) @php($bestM = array_search($best, $monthly))
                    <div class="d-flex gap-4 mb-3">
                        <div><div class="eyebrow">Year to date</div><div class="serif" style="font-size:1.75rem">{{ Money::short($ytd) }}</div></div>
                        <div><div class="eyebrow">Best month</div><div class="serif" style="font-size:1.75rem">{{ $best ? \Carbon\Carbon::create(null, $bestM + 1)->format('M').' · '.Money::short($best) : '—' }}</div></div>
                    </div>
                    <div class="chart-tip" id="revenueTip" role="status"></div>
                    <svg class="chart w-100" height="210" id="revenueChart" role="img" aria-label="Revenue collected by month"
                         data-labels='["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"]'
                         data-values='@json(array_map(fn ($v) => round($v / 1e6, 1), $monthly))'
                         data-partial="{{ now()->month - 1 }}"></svg>
                </div>
            </section>
        </div>
        <div class="col-xl-4 reveal d2">
            <section class="panel h-100">
                <div class="panel-head"><h2>Production pipeline</h2><span class="meta">{{ $pipelineTotal }} open</span>
                    @can('production.update-stage')<div class="tail"><a href="{{ route('workshop.index') }}" class="small">Board</a></div>@endcan</div>
                <div class="panel-body pt-2">
                    <ul class="list-unstyled m-0">
                        @foreach (OrderStage::pipeline() as $s)
                            <li class="py-2 {{ $loop->last ? 'pt-2' : 'border-bottom' }}">
                                <a href="{{ route('orders.index', ['stage' => $s->value]) }}" class="d-flex mb-1 text-reset text-decoration-none">
                                    <span class="status {{ $s->css() }}">{{ $s === OrderStage::Delivered ? 'Delivered this month' : $s->label() }}</span><span class="ms-auto mono">{{ $pipeline[$s->value] }}</span>
                                </a>
                                <div class="load"><div class="bar"><span style="width:{{ $pipelineTotal ? min(100, $pipeline[$s->value] / max(1, $pipelineTotal) * 100) : 0 }}%"></span></div></div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-5 reveal d3">
            <section class="panel h-100">
                <div class="panel-head">
                    <h2>Craftsman workload</h2><span class="live" id="workloadStamp">live</span>
                    @can('production.allocate')<div class="tail"><a href="{{ route('schedule.index') }}" class="small">Schedule</a></div>@endcan
                </div>
                <div class="panel-body pt-2" id="workload" data-endpoint="{{ route('ajax.workload') }}">
                    @for ($i = 0; $i < 4; $i++)<div class="py-2"><div class="skel w-50 mb-2"></div><div class="skel"></div></div>@endfor
                </div>
                <div class="panel-foot text-muted small-2">Hours logged plus planned this week against each bench. The rule marks the {{ config('apex.planning_limit') * 100 }}% planning limit. Refreshes every 30 seconds.</div>
            </section>
        </div>
        <div class="col-xl-7 reveal d3">
            <section class="panel h-100">
                <div class="panel-head"><h2>Due in the next 7 days</h2><span class="meta">{{ $dueSoon->count() }} orders</span>
                    <div class="tail"><a href="{{ route('orders.index', ['due' => 'week']) }}" class="small">All orders</a></div></div>
                @if ($dueSoon->isEmpty())
                    <x-empty art="bench" title="Nothing due this week">The next seven days are clear. A good moment to get ahead on drawings.</x-empty>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Order</th><th>Client</th><th>Stage</th><th class="t-right">Due</th></tr></thead>
                        <tbody>
                        @foreach ($dueSoon as $o)
                            <tr>
                                <td><a class="row-link mono" href="{{ route('orders.show', $o) }}">{{ $o->number }}</a><div class="text-muted small-2">{{ $o->title }}</div></td>
                                <td>{{ $o->client->name }}</td>
                                <td><x-stage :stage="$o->stage" /></td>
                                <td class="t-right num {{ $o->isLate() || ($o->due_date->lte(now()->addDays(3)) && $o->stage->position() < OrderStage::QualityCheck->position()) ? 'text-danger' : '' }}">{{ $o->due_date->format('D j M') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
