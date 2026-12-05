@php use App\Support\Money; @endphp
<!doctype html><html><head><meta charset="utf-8">@include('pdf._style')</head><body>
<span class="mark">A</span><span class="brand">{{ config('apex.company.name') }}</span>
<h1 style="margin-top:16px">{{ $report::title() }}</h1>
<div class="muted">{{ $report->subtitle() }} · prepared for {{ auth()->user()->name }}</div>
<div class="rule"></div>
<table class="kpi" style="margin-bottom:16px"><tr>@foreach ($report->summary() as $s)<td><div class="eyebrow">{{ $s['label'] }}</div><div class="v">{{ $s['value'] }}</div></td>@endforeach</tr></table>
<table>
    <thead><tr>@foreach ($report->columns() as $c)<th class="{{ ($c['align'] ?? '') === 'end' ? 'r' : '' }}">{{ $c['label'] }}</th>@endforeach</tr></thead>
    <tbody>
    @forelse ($rows as $row)
        <tr>@foreach ($report->columns() as $i => $c)<td class="{{ ($c['align'] ?? '') === 'end' ? 'r' : '' }} {{ $row[$i] === 'LATE' ? 'late' : '' }}">{{ ($c['money'] ?? false) ? Money::format($row[$i]) : $row[$i] }}</td>@endforeach</tr>
    @empty
        <tr><td colspan="{{ count($report->columns()) }}" class="muted">No data for this period.</td></tr>
    @endforelse
    </tbody>
</table>
<div class="foot">Generated {{ now()->format('j M Y H:i') }} · {{ count($rows) }} rows</div>
</body></html>
