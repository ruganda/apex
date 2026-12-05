@php use App\Support\Money; use App\Enums\RevisionStatus; @endphp
<x-portal-layout :title="$order->number">
    <header class="hero pb-4">
        <a href="{{ route('portal.home') }}" class="small"><i class="fa-solid fa-arrow-left me-1"></i>All orders</a>
        <div class="eyebrow mt-4 mb-3">{{ $order->number }}@if($order->client_po) · PO {{ $order->client_po }}@endif</div>
        <h1>{{ $order->title }}</h1>
        <p class="text-muted mt-3 mb-5">{{ $order->stage->isOpen() ? 'Planned delivery '.$order->due_date->format('l j F Y') : $order->stage->label() }} · {{ $order->site_address }}</p>
        <x-rail :order="$order" />
    </header>

    @php($pending = $order->revisions->firstWhere('status', RevisionStatus::Pending))
    @if ($pending)
    <section class="blk" id="review">
        <h2 class="mb-3">Review drawing revision {{ $pending->revision }}</h2>
        <div class="row g-4">
            <div class="col-md-5"><div class="drawing" style="height:220px">@include('partials.plan-drawing')<span class="stamp">{{ $order->number }} · REV {{ $pending->revision }}</span></div>
                <a href="{{ route('revisions.download', $pending) }}" class="btn btn-line btn-sm mt-2"><i class="fa-solid fa-download me-1"></i>Open full drawing</a></div>
            <div class="col-md-7">
                <p class="fw-medium mb-1">{{ $pending->title }}</p>
                @if ($pending->notes)<p class="text-muted small" style="white-space:pre-line">{{ $pending->notes }}</p>@endif
                <form method="post" action="{{ route('portal.revisions.review', $pending) }}" class="mt-3">@csrf
                    <label class="form-label" for="comment">Comments for the designer</label>
                    <textarea class="form-control mb-3" id="comment" name="comment" rows="3" placeholder="Required if you ask for changes"></textarea>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" name="decision" value="approve"><i class="fa-solid fa-check me-2"></i>Approve for production</button>
                        <button class="btn btn-line" name="decision" value="changes">Ask for changes</button>
                    </div>
                    <div class="form-text mt-2">Approving sends the order to the workshop. Your name and the time are recorded.</div>
                </form>
            </div>
        </div>
    </section>
    @endif

    <section class="blk">
        <div class="row g-5">
            <div class="col-lg-7">
                <h2 class="mb-3">Items</h2>
                <table class="table">
                    <thead><tr><th>Item</th><th class="t-right">Qty</th><th class="t-right">Amount, UGX</th></tr></thead>
                    <tbody>@foreach ($order->items as $i)<tr><td>{{ $i->description }}<div class="small-2 text-muted">{{ $i->details }}</div></td><td class="t-right num">{{ $i->qty }}</td><td class="t-right num">{{ Money::format($i->line_total) }}</td></tr>@endforeach</tbody>
                    <tfoot><tr><td colspan="2" class="t-right text-muted border-0">Total incl. VAT</td><td class="t-right num fw-semibold border-0">{{ Money::format($order->total) }}</td></tr></tfoot>
                </table>
                <h2 class="mb-3 mt-5">Drawings</h2>
                @forelse ($order->revisions as $r)
                    <div class="d-flex gap-3 py-2 border-bottom align-items-center"><span class="tag {{ $r->status === RevisionStatus::Approved ? 'solid' : '' }}">{{ $r->revision }}</span>
                        <div class="flex-grow-1"><div>{{ $r->title }}</div><div class="small-2 text-muted">{{ $r->status->label() }} · {{ $r->created_at->format('j M Y') }}</div></div>
                        @if ($r->file_path)<a href="{{ route('revisions.download', $r) }}" class="btn btn-ghost btn-sm" aria-label="Download revision {{ $r->revision }}"><i class="fa-solid fa-download"></i></a>@endif</div>
                @empty <p class="text-muted">No drawings yet.</p> @endforelse
            </div>
            <div class="col-lg-5">
                @if ($order->invoice)
                <h2 class="mb-3">Payments</h2>
                <div class="serif" style="font-size:2rem">{{ Money::format($order->invoice->balance()) }} <span class="text-muted" style="font-family:var(--font-sans);font-size:.875rem">UGX due</span></div>
                <div class="load my-3"><div class="bar"><span style="width:{{ $order->invoice->paidPercent() }}%;background:var(--ok)"></span></div><span class="pct">{{ $order->invoice->paidPercent() }}%</span></div>
                <a href="{{ route('invoices.pdf', $order->invoice) }}" class="d-block small mb-2"><i class="fa-regular fa-file-pdf me-1"></i>Invoice {{ $order->invoice->number }}</a>
                @foreach ($order->invoice->payments as $p)<a href="{{ route('payments.pdf', $p) }}" class="d-block small mb-2"><i class="fa-regular fa-file-pdf me-1"></i>Receipt {{ $p->receipt_number }} · {{ Money::format($p->amount) }}</a>@endforeach
                @endif
                <h2 class="mb-3 mt-5">Updates</h2>
                <ul class="timeline">
                    @forelse ($order->activities->take(10) as $a)
                        <li><span class="dot {{ $loop->first ? 'fill' : '' }}"></span><div class="t">{{ $a->user?->isClient() ? 'You' : 'Apex' }} {{ $a->body }}</div><div class="w">{{ $a->created_at->format('d M · H:i') }}</div></li>
                    @empty <li class="text-muted">No updates yet.</li> @endforelse
                </ul>
            </div>
        </div>
    </section>
</x-portal-layout>
