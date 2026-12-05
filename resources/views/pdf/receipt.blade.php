@php use App\Support\Money; $c = config('apex.company'); $inv = $payment->invoice; @endphp
<!doctype html><html><head><meta charset="utf-8">@include('pdf._style')</head><body>
<table><tr>
    <td style="border:0;padding:0"><span class="mark">A</span><span class="brand">Apex Custom Furniture<small>&amp; Commercial Interiors Ltd</small></span>
        <h1 style="margin-top:18px">Payment receipt</h1><div class="mono muted">{{ $payment->receipt_number }}</div></td>
    <td style="border:0;padding:0" class="r muted">{!! implode('<br>', array_map('e', $c['address'])) !!}<br>TIN {{ $c['tin'] }}</td>
</tr></table>
<div class="rule"></div>
<p style="font-size:12px;margin:14px 0 20px">Received with thanks from <b>{{ $inv->client->name }}</b> the sum of <b>UGX {{ Money::format($payment->amount) }}</b>.</p>
<table>
    <tr><td class="muted" style="width:35%">Payment date</td><td>{{ $payment->paid_at->format('j F Y') }}</td></tr>
    <tr><td class="muted">Method</td><td>{{ $payment->method->label() }}</td></tr>
    <tr><td class="muted">Reference</td><td class="mono">{{ $payment->reference ?? '—' }}</td></tr>
    <tr><td class="muted">Against invoice</td><td class="mono">{{ $inv->number }} · order {{ $inv->order->number }}</td></tr>
    <tr><td class="muted">Invoice total</td><td>UGX {{ Money::format($inv->total) }}</td></tr>
    <tr><td class="muted">Balance after this payment</td><td class="b">UGX {{ Money::format(max(0, $inv->total - $inv->payments()->where('id', '<=', $payment->id)->sum('amount'))) }}</td></tr>
    <tr><td class="muted">Received by</td><td>{{ $payment->recorder?->name ?? '—' }}</td></tr>
</table>
<div class="foot">{{ $c['name'] }} · This receipt was generated electronically on {{ now()->format('j M Y H:i') }}.</div>
</body></html>
