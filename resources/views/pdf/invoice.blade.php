@php use App\Support\Money; $c = config('apex.company'); @endphp
<!doctype html><html><head><meta charset="utf-8">@include('pdf._style')</head><body>
<table><tr>
    <td style="border:0;padding:0"><span class="mark">A</span><span class="brand">Apex Custom Furniture<small>&amp; Commercial Interiors Ltd</small></span>
        <h1 style="margin-top:18px">Invoice</h1><div class="mono muted">{{ $invoice->number }}</div></td>
    <td style="border:0;padding:0" class="r muted">{!! implode('<br>', array_map('e', $c['address'])) !!}<br>TIN {{ $c['tin'] }}<br>{{ $c['email'] }} · {{ $c['phone'] }}</td>
</tr></table>
<div class="rule"></div>
<table><tr>
    <td style="border:0;padding:0;width:50%"><div class="eyebrow">Billed to</div><b>{{ $invoice->client->name }}</b><br>@if($invoice->client->contact_name)Attn. {{ $invoice->client->contact_name }}<br>@endif{{ $invoice->client->address }}@if($invoice->client->tin)<br>TIN {{ $invoice->client->tin }}@endif</td>
    <td style="border:0;padding:0">
        <table>
            <tr><td class="muted" style="border:0;padding:1px 0">Order</td><td class="r mono" style="border:0;padding:1px 0">{{ $invoice->order->number }}</td></tr>
            @if($invoice->order->client_po)<tr><td class="muted" style="border:0;padding:1px 0">Client PO</td><td class="r mono" style="border:0;padding:1px 0">{{ $invoice->order->client_po }}</td></tr>@endif
            <tr><td class="muted" style="border:0;padding:1px 0">Issued</td><td class="r" style="border:0;padding:1px 0">{{ $invoice->issued_at->format('j F Y') }}</td></tr>
            <tr><td class="muted" style="border:0;padding:1px 0">Balance due</td><td class="r" style="border:0;padding:1px 0">{{ $invoice->due_at->format('j F Y') }}</td></tr>
            <tr><td class="muted" style="border:0;padding:1px 0">Status</td><td class="r" style="border:0;padding:1px 0">{{ $invoice->status->label() }}</td></tr>
        </table>
    </td>
</tr></table>
<table style="margin-top:18px">
    <thead><tr><th>Description</th><th class="r">Qty</th><th class="r">Unit, UGX</th><th class="r">Amount, UGX</th></tr></thead>
    <tbody>@foreach ($invoice->order->items as $i)<tr><td>{{ $i->description }}@if($i->details)<br><span class="muted">{{ $i->details }}</span>@endif</td><td class="r">{{ $i->qty }}</td><td class="r">{{ Money::format($i->unit_price) }}</td><td class="r">{{ Money::format($i->line_total) }}</td></tr>@endforeach</tbody>
</table>
<table style="margin-top:14px"><tr>
    <td style="border:0;width:50%" class="muted"><div class="eyebrow">Payment</div>{{ $c['bank'] }}<br>{{ $c['mobile_money'] }}<br>Quote {{ $invoice->number }} as reference.@if($invoice->notes)<br><br><span style="color:#1b1a17">{{ $invoice->notes }}</span>@endif</td>
    <td style="border:0;padding:0">
        <table class="totals">
            <tr><td class="muted">Subtotal</td><td class="r">{{ Money::format($invoice->subtotal) }}</td></tr>
            <tr><td class="muted">VAT {{ config('apex.vat_rate') * 100 }}%</td><td class="r">{{ Money::format($invoice->vat_amount) }}</td></tr>
            <tr><td>Total</td><td class="r">{{ Money::format($invoice->total) }}</td></tr>
            @foreach ($invoice->payments as $p)<tr><td class="muted">Paid · {{ $p->receipt_number }}, {{ $p->paid_at->format('j M Y') }}</td><td class="r muted">-{{ Money::format($p->amount) }}</td></tr>@endforeach
            <tr class="grand"><td>Balance due, UGX</td><td class="r">{{ Money::format($invoice->balance()) }}</td></tr>
        </table>
    </td>
</tr></table>
<div class="foot">{{ $c['name'] }} · Generated {{ now()->format('j M Y H:i') }}</div>
</body></html>
