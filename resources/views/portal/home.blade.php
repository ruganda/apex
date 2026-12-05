@php use App\Support\Money; use App\Enums\OrderStage; use App\Enums\RevisionStatus; @endphp
<x-portal-layout title="Overview">
    @if ($focus)
    <header class="hero reveal">
        <div class="eyebrow mb-3">{{ $focus->number }} · {{ $focus->title }}</div>
        @php($pending = $focus->revisions->firstWhere('status', RevisionStatus::Pending))
        <h1>
            @if ($pending) A new drawing is <em>ready for your review</em>.
            @elseif ($focus->stage === OrderStage::Delivered) Your {{ \Illuminate\Support\Str::lower($focus->title) }} was <em>delivered</em>.
            @else Your {{ \Illuminate\Support\Str::lower($focus->title) }} is <em>{{ match ($focus->stage) { OrderStage::Design => 'being designed', OrderStage::DesignApproved => 'approved for the workshop', OrderStage::InProduction => 'in production', OrderStage::QualityCheck => 'in quality check', OrderStage::Ready => 'ready for delivery', default => \Illuminate\Support\Str::lower($focus->stage->label()) } }}</em>.
            @endif
        </h1>
        <p class="text-muted mt-3 mb-5" style="font-size:1rem;max-width:56ch">
            @if ($pending) Revision {{ $pending->revision }}: {{ $pending->title }}. Approve it or ask for changes below.
            @elseif ($focus->stage->isOpen()) Planned delivery <strong class="text-body">{{ $focus->due_date->format('l j F') }}</strong>. {{ $focus->salesAgent->firstName() }} will confirm the delivery slot with you.
            @else Delivered {{ $focus->delivered_at?->format('j F Y') }}. Thank you for working with us.
            @endif
        </p>
        <x-rail :order="$focus" />
        <div class="mt-4 d-flex gap-2 flex-wrap">
            <a href="{{ route('portal.orders.show', $focus) }}" class="btn btn-ink">Order details</a>
            @if ($pending)<a href="{{ route('portal.orders.show', $focus) }}#review" class="btn btn-primary">Review revision {{ $pending->revision }}</a>@endif
        </div>
    </header>
    @else
    <header class="hero"><h1>Welcome, {{ auth()->user()->firstName() }}.</h1><p class="text-muted mt-3">You have no orders with us yet.</p></header>
    @endif

    <section class="blk reveal d1" id="orders">
        <div class="d-flex align-items-baseline mb-3"><h2>Orders</h2><span class="text-muted ms-3 small">{{ $orders->count() }} in total</span></div>
        @foreach ($orders as $o)
            <a class="orderrow" href="{{ route('portal.orders.show', $o) }}"><div><div class="fw-medium">{{ $o->title }}</div><div class="mono small-2 text-muted">{{ $o->number }}</div></div>
                <x-stage :stage="$o->stage" /><span class="num text-muted hide-sm">{{ $o->stage->isOpen() ? 'Due '.$o->due_date->format('j M') : $o->due_date->format('j M Y') }}</span><i class="fa-solid fa-chevron-right text-muted small hide-sm"></i></a>
        @endforeach
    </section>

    <section class="blk reveal d2" id="billing">
        <div class="row g-5">
            <div class="col-lg-4">
                <h2 class="mb-2">Invoices &amp; receipts</h2>
                <p class="text-muted small">Pay by bank transfer or mobile money using the invoice number as reference.<br>{{ config('apex.company.bank') }}<br>{{ config('apex.company.mobile_money') }}</p>
                @if ($openInvoice)
                    <div class="serif mt-4" style="font-size:2.5rem;line-height:1">{{ Money::format($openInvoice->balance()) }}</div>
                    <div class="text-muted small mb-3">UGX due {{ $openInvoice->due_at->format('j M') }} · {{ $openInvoice->number }}</div>
                    <div class="load"><div class="bar"><span style="width:{{ $openInvoice->paidPercent() }}%;background:var(--ok)"></span></div><span class="pct">{{ $openInvoice->paidPercent() }}%</span></div>
                @else
                    <div class="callout ok mt-4 small">You have no outstanding balance.</div>
                @endif
            </div>
            <div class="col-lg-8">
                <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Document</th><th>Date</th><th class="t-right">Amount, UGX</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($documents as $d)
                        <tr><td><span class="mono">{{ $d['number'] }}</span><div class="small-2 text-muted">{{ $d['label'] }}</div></td><td class="num">{{ $d['date']->format('j M Y') }}</td><td class="t-right num">{{ Money::format($d['amount']) }}</td>
                            <td class="t-right"><a href="{{ $d['url'] }}" class="btn btn-ghost btn-sm"><i class="fa-solid fa-download me-1"></i>PDF</a></td></tr>
                    @empty
                        <tr><td colspan="4" class="empty-cell"><x-empty art="drawer" title="No invoices yet" compact>Invoices appear here as soon as we issue them.</x-empty></td></tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </section>

    <section class="blk reveal d3" id="docs">
        <div class="d-flex align-items-baseline mb-3"><h2>Drawings</h2><span class="text-muted ms-3 small">Design specifications for your orders</span></div>
        <div class="row g-3">
            @forelse ($drawings->take(9) as $r)
                <div class="col-md-4"><a class="doccard" href="{{ route('revisions.download', $r) }}"><div class="drawing thumb"></div>
                    <div class="text-truncate"><div class="fw-medium text-truncate">{{ $r->order->title }} · rev {{ $r->revision }}</div><div class="small-2 text-muted">{{ $r->status->label() }} · {{ $r->created_at->format('j M Y') }}</div></div>
                    <i class="fa-solid fa-download ms-auto text-muted"></i></a></div>
            @empty
                <div class="col-12 text-muted">No drawings yet.</div>
            @endforelse
        </div>
    </section>

    @if ($manager)
    <section class="blk d-flex align-items-center gap-3 mb-5 flex-wrap">
        <span class="avatar lg">{{ $manager->initials() }}</span>
        <div><div class="fw-medium">{{ $manager->name }}, your account manager</div><div class="text-muted small">{{ $manager->phone }} · {{ $manager->email }}</div></div>
    </section>
    @endif
</x-portal-layout>
