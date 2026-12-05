@php use App\Support\Money; $key = $report::key(); $q = request()->only(['from', 'to']); @endphp
<x-app-layout title="Reports" :crumbs="['Finance', 'Reports']">
    <x-page-head title="Reports" lead="Pick a summary, set the period, preview it, then export." />
    <div class="row g-4">
        <div class="col-xl-3 reveal d1">
            <nav class="panel rep-list" aria-label="Reports">
                @foreach ($available as $k => $class)
                    <a href="{{ route('reports.index', array_merge($q, ['report' => $k])) }}" class="{{ $k === $key ? 'on' : '' }}" @if($k === $key) aria-current="page" @endif>
                        <div class="fw-medium">{{ $class::title() }}</div><div class="d">{{ $class::description() }}</div>
                    </a>
                @endforeach
            </nav>
        </div>
        <div class="col-xl-9 reveal d2">
            <section class="panel mb-4">
                <div class="panel-body">
                    @if ($report::dated())
                    <form class="row g-3 align-items-end" method="get">
                        <input type="hidden" name="report" value="{{ $key }}">
                        <div class="col-sm-4"><label class="form-label" for="from">From</label><input type="date" class="form-control" id="from" name="from" value="{{ request('from', today()->startOfMonth()->toDateString()) }}"></div>
                        <div class="col-sm-4"><label class="form-label" for="to">To</label><input type="date" class="form-control" id="to" name="to" value="{{ request('to', today()->toDateString()) }}"></div>
                        <div class="col-sm-4 d-flex gap-2">
                            <button class="btn btn-line flex-fill">Update preview</button>
                            <div class="dropdown"><button type="button" class="btn btn-ghost" data-bs-toggle="dropdown" aria-label="Presets"><i class="fa-regular fa-calendar"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    @foreach (['This month' => [today()->startOfMonth(), today()], 'Last month' => [today()->subMonthNoOverflow()->startOfMonth(), today()->subMonthNoOverflow()->endOfMonth()], 'This quarter' => [today()->firstOfQuarter(), today()], 'Year to date' => [today()->startOfYear(), today()]] as $label => [$a, $b])
                                        <li><a class="dropdown-item" href="{{ route('reports.index', ['report' => $key, 'from' => $a->toDateString(), 'to' => $b->toDateString()]) }}">{{ $label }}</a></li>
                                    @endforeach
                                </ul></div>
                        </div>
                    </form>
                    @else
                        <p class="text-muted mb-0">This report is a snapshot of the current state, so it has no date range.</p>
                    @endif
                    <div class="mt-4">
                        <span class="form-label d-block">Export</span>
                        <div class="fmt">
                            <a href="{{ route('reports.export', array_merge($q, ['report' => $key, 'format' => 'pdf'])) }}"><i class="fa-regular fa-file-pdf"></i><span><span class="d-block fw-medium">PDF</span><span class="small-2 text-muted">For management</span></span></a>
                            <a href="{{ route('reports.export', array_merge($q, ['report' => $key, 'format' => 'xlsx'])) }}"><i class="fa-regular fa-file-excel"></i><span><span class="d-block fw-medium">Excel</span><span class="small-2 text-muted">Formatted workbook</span></span></a>
                            <a href="{{ route('reports.export', array_merge($q, ['report' => $key, 'format' => 'csv'])) }}"><i class="fa-solid fa-file-csv"></i><span><span class="d-block fw-medium">CSV</span><span class="small-2 text-muted">Raw rows</span></span></a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head"><h2>Preview · {{ $report::title() }}</h2><span class="meta">{{ $report->subtitle() }}</span></div>
                <div class="panel-body border-bottom">
                    <div class="row g-3">
                        @foreach ($report->summary() as $s)
                            <div class="col-6 col-md"><div class="eyebrow">{{ $s['label'] }}</div><div class="serif" style="font-size:1.75rem">{{ $s['value'] }}</div></div>
                        @endforeach
                    </div>
                </div>
                @if (empty($rows))
                    <x-empty art="chart" title="No data for this period">Pick a wider date range to see results.</x-empty>
                @else
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr>@foreach ($report->columns() as $c)<th class="{{ ($c['align'] ?? '') === 'end' ? 't-right' : '' }}">{{ $c['label'] }}</th>@endforeach</tr></thead>
                        <tbody>
                        @foreach ($rows as $row)
                            <tr>@foreach ($report->columns() as $i => $c)
                                <td class="{{ ($c['align'] ?? '') === 'end' ? 't-right num' : '' }} {{ $row[$i] === 'LATE' ? 'text-danger' : '' }}">{{ ($c['money'] ?? false) ? Money::format($row[$i]) : $row[$i] }}</td>
                            @endforeach</tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
                <div class="pager"><span>Showing <span class="mono">{{ count($rows) }}</span> of <span class="mono">{{ $rowCount }}</span> rows. Exports include every row.</span></div>
            </section>
        </div>
    </div>
</x-app-layout>
