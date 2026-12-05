@php use App\Support\Money; $c = config('apex.company'); @endphp
<x-app-layout :title="$invoice->number" :crumbs="[['Invoices', route('invoices.index')], $invoice->number]">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4 reveal" style="max-width:820px;margin:0 auto">
        @if ($invoice->isOverdue())<span class="status s-overdue">Overdue {{ $invoice->daysOverdue() }} days · balance {{ Money::format($invoice->balance()) }}</span>
        @else<span class="status {{ $invoice->status->css() }}">{{ $invoice->status->label() }}@if($invoice->balance()) · balance {{ Money::format($invoice->balance()) }}@endif</span>@endif
        <div class="ms-auto d-flex gap-2">
            <a class="btn btn-line" href="{{ route('invoices.pdf', $invoice) }}"><i class="fa-regular fa-file-pdf me-2"></i>PDF</a>
            @can('void', $invoice)
                <form method="post" action="{{ route('invoices.void', $invoice) }}" onsubmit="return confirm('Void {{ $invoice->number }}?')">@csrf<button class="btn btn-line">Void</button></form>
            @endcan
            @can('recordPayment', $invoice)<button class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#pay">Record payment</button>@endcan
        </div>
    </div>

    <article class="doc reveal d1">
        <div class="d-flex align-items-start flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-4"><span class="brand-mark">A</span><span class="brand-name">Apex Custom Furniture<small>&amp; Commercial Interiors Ltd</small></span></div>
                <h2>Invoice</h2>
                <div class="mono text-muted mt-2">{{ $invoice->number }}</div>
            </div>
            <div class="ms-auto text-end small text-ink-2" style="line-height:1.7">{!! implode('<br>', array_map('e', $c['address'])) !!}<br>TIN {{ $c['tin'] }}<br>{{ $c['email'] }}</div>
        </div>
        <div class="rule2"></div>
        <div class="row py-4 small">
            <div class="col-sm-5"><div class="eyebrow mb-1">Billed to</div><strong>{{ $invoice->client->name }}</strong><br>
                @if($invoice->client->contact_name)Attn. {{ $invoice->client->contact_name }}<br>@endif {{ $invoice->client->address }}@if($invoice->client->tin)<br>TIN {{ $invoice->client->tin }}@endif</div>
            <div class="col-sm-7">
                <dl class="dl" style="grid-template-columns:1fr auto">
                    <dt>Order</dt><dd class="mono text-end"><a href="{{ route('orders.show', $invoice->order) }}">{{ $invoice->order->number }}</a></dd>
                    @if($invoice->order->client_po)<dt>Client PO</dt><dd class="mono text-end">{{ $invoice->order->client_po }}</dd>@endif
                    <dt>Issued</dt><dd class="num text-end">{{ $invoice->issued_at->format('j F Y') }}</dd>
                    <dt>Balance due</dt><dd class="num text-end">{{ $invoice->order->balance_terms }} · {{ $invoice->due_at->format('j M Y') }}</dd>
                </dl>
            </div>
        </div>
        <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Description</th><th class="t-right">Qty</th><th class="t-right">Unit, UGX</th><th class="t-right">Amount, UGX</th></tr></thead>
            <tbody>
            @foreach ($invoice->order->items as $item)
                <tr><td>{{ $item->description }}@if($item->details)<div class="text-muted small-2">{{ $item->details }}</div>@endif</td><td class="t-right num">{{ $item->qty }}</td><td class="t-right num">{{ Money::format($item->unit_price) }}</td><td class="t-right num">{{ Money::format($item->line_total) }}</td></tr>
            @endforeach
            </tbody>
        </table>
        </div>
        <div class="row mt-3">
            <div class="col-sm-6 small text-muted"><div class="eyebrow mb-1">Payment</div>{{ $c['bank'] }}<br>{{ $c['mobile_money'] }}<br>Quote the invoice number as reference.
                @if($invoice->notes)<div class="mt-3 text-body">{{ $invoice->notes }}</div>@endif</div>
            <div class="col-sm-6 small">
                <div class="total-line"><span class="text-muted">Subtotal</span><span class="num">{{ Money::format($invoice->subtotal) }}</span></div>
                <div class="total-line"><span class="text-muted">VAT {{ config('apex.vat_rate') * 100 }}%</span><span class="num">{{ Money::format($invoice->vat_amount) }}</span></div>
                <div class="total-line"><span>Total</span><span class="num">{{ Money::format($invoice->total) }}</span></div>
                @foreach ($invoice->payments as $p)
                    <div class="total-line text-muted"><span>Paid · <a href="{{ route('payments.pdf', $p) }}" class="text-muted">{{ $p->receipt_number }}</a>, {{ $p->paid_at->format('j M') }}</span><span class="num">−{{ Money::format($p->amount) }}</span></div>
                @endforeach
                <div class="total-line grand"><span>Balance due, UGX</span><span class="num">{{ Money::format($invoice->balance()) }}</span></div>
            </div>
        </div>
    </article>

    @can('recordPayment', $invoice)
        @push('modals')@include('invoices.partials.pay-form', ['invoices' => collect([$invoice]), 'selected' => $invoice])@endpush
    @endcan
</x-app-layout>
