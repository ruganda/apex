{{-- Record-payment drawer. $invoices: collection of payable invoices; $selected: preselected invoice or null --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="pay" aria-labelledby="payTitle">
    <div class="offcanvas-header"><div class="offcanvas-title" id="payTitle">Record payment</div><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button></div>
    <div class="offcanvas-body">
        <form method="post" enctype="multipart/form-data" id="payForm" action="{{ $selected ? route('payments.store', $selected) : '#' }}">
            @csrf
            <label class="form-label" for="payInvoice">Invoice</label>
            <select class="form-select mb-2" id="payInvoice" required>
                @unless($selected)<option value="">Choose an invoice…</option>@endunless
                @foreach ($invoices as $inv)
                    <option value="{{ route('payments.store', $inv) }}" data-balance="{{ $inv->balance() }}" data-total="{{ $inv->total }}" data-count="{{ $inv->payments_count ?? $inv->payments->count() }}" @selected($selected?->is($inv))>{{ $inv->number }} · {{ $inv->client->name }}</option>
                @endforeach
            </select>
            <div class="callout ok mb-4 small" id="payBalance" @unless($selected) style="display:none" @endunless>
                @if ($selected) Balance <span class="num fw-semibold">{{ \App\Support\Money::format($selected->balance()) }}</span> of {{ \App\Support\Money::format($selected->total) }} @endif
            </div>
            <div class="row g-3 mb-3">
                <div class="col-7"><label class="form-label" for="payAmount">Amount, UGX</label><input class="form-control num text-end" id="payAmount" name="amount" value="{{ old('amount', $selected?->balance()) }}" inputmode="numeric" required></div>
                <div class="col-5"><label class="form-label" for="payDate">Date</label><input type="date" class="form-control" id="payDate" name="paid_at" value="{{ old('paid_at', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required></div>
            </div>
            <label class="form-label">Method</label>
            <div class="segmented mb-3 w-100 d-flex" role="radiogroup">
                @foreach ($methods as $m)
                    <input type="radio" class="btn-check" name="method" id="m-{{ $m->value }}" value="{{ $m->value }}" @checked(old('method', 'bank_transfer') === $m->value)>
                    <label class="btn flex-fill" for="m-{{ $m->value }}">{{ $m->label() }}</label>
                @endforeach
            </div>
            <label class="form-label" for="payRef">Reference</label>
            <input class="form-control mb-3" id="payRef" name="reference" value="{{ old('reference') }}" placeholder="Bank ref, cheque or mobile money transaction ID">
            <label class="form-label" for="payProof">Proof of payment</label>
            <input type="file" class="form-control mb-3" id="payProof" name="proof" accept=".pdf,.png,.jpg,.jpeg">
            <label class="form-label" for="payNotes">Notes</label>
            <input class="form-control mb-4" id="payNotes" name="notes" value="{{ old('notes') }}">
            <button class="btn btn-primary w-100">Record and issue receipt</button>
        </form>
    </div>
</div>
