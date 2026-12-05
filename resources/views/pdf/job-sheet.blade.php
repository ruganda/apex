<!doctype html><html><head><meta charset="utf-8">@include('pdf._style')</head><body>
<span class="mark">A</span><span class="brand">Workshop job sheet</span>
<h1 style="margin-top:16px">{{ $order->title }}</h1>
<div class="mono muted">{{ $order->number }} · {{ $order->client->name }} · due {{ $order->due_date->format('D j M Y') }}</div>
<div class="rule"></div>
<table>
    <tr><td class="muted" style="width:25%">Stage</td><td>{{ $order->stage->label() }}</td></tr>
    <tr><td class="muted">Designer</td><td>{{ $order->designer?->name ?? '—' }}</td></tr>
    <tr><td class="muted">Craftsman</td><td>{{ $order->craftsman?->name ?? 'Not allocated' }} {{ $order->craftsman?->team ? '· '.$order->craftsman->team : '' }}</td></tr>
    <tr><td class="muted">Bench window</td><td>{{ $order->production_start ? $order->production_start->format('j M').' – '.($order->production_end ?? $order->due_date)->format('j M') : '—' }}</td></tr>
    <tr><td class="muted">Approved drawing</td><td>{{ ($r = $order->revisions->firstWhere('status', \App\Enums\RevisionStatus::Approved)) ? 'Rev '.$r->revision.' · '.$r->title : 'None yet' }}</td></tr>
    <tr><td class="muted">Site</td><td>{{ $order->site_address }}</td></tr>
</table>
<table style="margin-top:16px"><thead><tr><th>Item</th><th class="r">Qty</th><th class="r">Bench hours</th></tr></thead>
    <tbody>@foreach ($order->items as $i)<tr><td>{{ $i->description }}<br><span class="muted">{{ $i->details }}</span></td><td class="r">{{ $i->qty }}</td><td class="r">{{ $i->bench_hours }}</td></tr>@endforeach</tbody></table>
<div class="eyebrow" style="margin-top:18px">Specification</div>
<div style="white-space:pre-line">{{ $order->specification ?: '—' }}</div>
<div class="eyebrow" style="margin-top:24px">Quality check</div>
<table><tr><td style="width:50%">Finish matches approved sample</td><td>☐</td></tr><tr><td>Dimensions within ±2 mm of drawing</td><td>☐</td></tr><tr><td>Hardware fitted and tested</td><td>☐</td></tr><tr><td>Packed and labelled for site</td><td>☐</td></tr></table>
<div class="foot">Printed {{ now()->format('j M Y H:i') }}</div>
</body></html>
