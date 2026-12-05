@php use App\Support\Money; $st = request('status', 'outstanding'); $u = auth()->user(); @endphp
<x-app-layout title="Invoices" :crumbs="['Finance', 'Invoices']">
    <x-page-head title="Invoices & payments" lead="Deposits, progress payments and balances for every order.">
        <x-slot:actions>
            @if ($u->can('reports.finance'))<a href="{{ route('reports.index', ['report' => 'unpaid-invoices']) }}" class="btn btn-line"><i class="fa-regular fa-chart-bar me-2"></i>Unpaid report</a>@endif
            @if ($uninvoiced->isNotEmpty())<button class="btn btn-line" data-bs-toggle="modal" data-bs-target="#newInvoice"><i class="fa-regular fa-file-lines me-2"></i>Generate invoice</button>@endif
            @can('payments.record')<button class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#pay"><i class="fa-solid fa-plus me-2"></i>Record payment</button>@endcan
        </x-slot:actions>
    </x-page-head>

    <section class="panel mb-4 reveal d1">
        <div class="row g-0">
            <div class="col-md-3 p-4 border-end">
                <div class="eyebrow">Outstanding</div>
                <div class="serif" style="font-size:2.25rem;line-height:1.1">{{ Money::short($outstandingTotal) }}</div>
                <div class="text-muted small-2">{{ $counts['outstanding'] }} invoices · UGX</div>
            </div>
            <div class="col-md-9 p-4">
                <div class="d-flex mb-2"><span class="eyebrow">Ageing</span><span class="ms-auto small-2 text-muted">by days since issue</span></div>
                @php($colors = ['var(--heat-2)', 'var(--heat-3)', 'var(--warn)', 'var(--danger)'])
                <div class="d-flex" style="height:10px;border-radius:3px;overflow:hidden;gap:2px;background:var(--surface-2)">
                    @foreach ($ageing->values() as $i => $v)@if($v > 0)<div style="flex:{{ $v }};background:{{ $colors[$i] }}"></div>@endif @endforeach
                </div>
                <div class="row mt-3 small">
                    @foreach ($ageing as $label => $v)
                        <div class="col"><div class="text-muted small-2 {{ $loop->last && $v > 0 ? 'text-danger' : '' }}">{{ $label }}</div><div class="num {{ $loop->last && $v > 0 ? 'text-danger' : '' }}">{{ Money::short($v) }}</div></div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="panel reveal d2">
        <form class="filterbar" method="get" data-autosubmit>
            <input type="hidden" name="status" value="{{ $st }}">
            <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Invoice, order or client" aria-label="Search invoices"></div>
            @foreach (['outstanding' => 'Unpaid', 'partial' => 'Part-paid', 'overdue' => 'Overdue', 'paid' => 'Paid', 'all' => 'All'] as $k => $label)
                <a class="chip {{ $st === $k ? 'on' : '' }}" href="{{ route('invoices.index', array_merge(request()->except('page'), ['status' => $k])) }}">{{ $label }} @isset($counts[$k])<span class="n">{{ $counts[$k] }}</span>@endisset</a>
            @endforeach
            <select class="form-select ms-auto" name="issued" aria-label="Issued">
                <option value="">Issued: any time</option>
                <option value="month" @selected(request('issued') === 'month')>This month</option>
                <option value="quarter" @selected(request('issued') === 'quarter')>Last 3 months</option>
            </select>
        </form>
        @if ($invoices->isEmpty())
            <x-empty art="search" title="No invoices match">Try another number or client, or <a href="{{ route('invoices.index') }}">clear the filters</a>.</x-empty>
        @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Invoice</th><th>Client</th><th>Order</th><th>Status</th><th class="t-right">Total</th><th class="t-right">Paid</th><th class="t-right">Balance</th><th class="t-right">Due</th><th></th></tr></thead>
                <tbody>
                @foreach ($invoices as $inv)
                    <tr>
                        <td><a href="{{ route('invoices.show', $inv) }}" class="row-link mono">{{ $inv->number }}</a></td>
                        <td>{{ $inv->client->name }}</td>
                        <td><a class="mono text-muted" href="{{ route('orders.show', $inv->order) }}">{{ $inv->order->number }}</a></td>
                        <td>@if ($inv->isOverdue())<span class="status s-overdue">Overdue {{ $inv->daysOverdue() }}d</span>@else<span class="status {{ $inv->status->css() }}">{{ $inv->status === App\Enums\InvoiceStatus::Unpaid ? 'Deposit unpaid' : $inv->status->label() }}</span>@endif</td>
                        <td class="t-right num">{{ Money::format($inv->total) }}</td>
                        <td class="t-right num">{{ Money::format($inv->amount_paid) }}</td>
                        <td class="t-right num fw-semibold {{ $inv->balance() ? '' : 'text-muted fw-normal' }}">{{ Money::format($inv->balance()) }}</td>
                        <td class="t-right num {{ $inv->isOverdue() ? 'text-danger' : '' }}">{{ $inv->balance() ? $inv->due_at->format('d M') : '—' }}</td>
                        <td class="t-right">
                            @can('recordPayment', $inv)
                                <button class="btn btn-line btn-sm" data-bs-toggle="offcanvas" data-bs-target="#pay" data-invoice="{{ route('payments.store', $inv) }}">Record</button>
                            @else
                                <a class="btn btn-ghost btn-sm" href="{{ route('invoices.pdf', $inv) }}" aria-label="Download PDF"><i class="fa-regular fa-file-pdf"></i></a>
                            @endcan
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
        <x-pager :paginator="$invoices" noun="invoices" />
    </section>

    @push('modals')
        @can('payments.record')
            @include('invoices.partials.pay-form', ['invoices' => $payable, 'selected' => null])
        @endcan
        @if ($uninvoiced->isNotEmpty())
        <div class="modal fade" id="newInvoice" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" id="newInvoiceForm" action="#">@csrf
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Generate invoice</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <label class="form-label">Order</label>
                <select class="form-select mb-3" required onchange="this.form.action=this.value">
                    <option value="">Orders without an invoice…</option>
                    @foreach ($uninvoiced as $o)<option value="{{ route('invoices.store', $o) }}">{{ $o->number }} · {{ $o->client->name }} · UGX {{ Money::format($o->total) }}</option>@endforeach
                </select>
                <label class="form-label">Balance due</label><input type="date" class="form-control mb-3" name="due_at" value="{{ today()->addDays(30)->toDateString() }}" required>
                <label class="form-label">Notes on invoice</label><textarea class="form-control" name="notes" rows="2"></textarea>
            </div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Issue invoice</button></div>
        </form></div></div>
        @endif
    @endpush
</x-app-layout>
