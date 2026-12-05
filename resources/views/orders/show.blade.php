@php use App\Support\Money; use App\Enums\OrderStage; use App\Enums\RevisionStatus; $u = auth()->user(); $next = $order->stage->next(); @endphp
<x-app-layout :title="$order->number" :crumbs="[['Orders', route('orders.index')], $order->number]">
    <x-page-head :title="$order->title">
        <x-slot:below>
            <p>{{ $order->client->name }} · booked by {{ $order->salesAgent->name }} on {{ $order->created_at->format('j M Y') }} · due <strong class="text-body">{{ $order->due_date->format('D j M') }}</strong>
                @if ($order->isLate())<span class="text-danger"> · {{ (int) $order->due_date->diffInDays(today()) }} days late</span>@endif</p>
        </x-slot:below>
        <x-slot:actions>
            @if ($showFinance && $order->invoice)
                <a href="{{ route('invoices.show', $order->invoice) }}" class="btn btn-line"><i class="fa-regular fa-file-lines me-2"></i>{{ $order->invoice->number }}</a>
            @elseif ($u->can('create', [App\Models\Invoice::class, $order]))
                <button class="btn btn-line" data-bs-toggle="modal" data-bs-target="#invoiceModal"><i class="fa-regular fa-file-lines me-2"></i>Generate invoice</button>
            @endif
            <div class="dropdown">
                <button class="btn btn-line" data-bs-toggle="dropdown" aria-label="More actions"><i class="fa-solid fa-ellipsis"></i></button>
                <ul class="dropdown-menu dropdown-menu-end">
                    @can('update', $order)<li><a class="dropdown-item" href="{{ route('orders.edit', $order) }}"><i class="fa-regular fa-pen-to-square me-2"></i>Edit order</a></li>@endcan
                    <li><a class="dropdown-item" href="{{ route('orders.job-sheet', $order) }}"><i class="fa-regular fa-file-pdf me-2"></i>Job sheet (PDF)</a></li>
                    @can('cancel', $order)
                        <li><hr class="dropdown-divider"></li>
                        <li><button class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#cancelModal"><i class="fa-solid fa-ban me-2"></i>Cancel order</button></li>
                    @endcan
                </ul>
            </div>
            @if ($next && in_array($next, $transitions, true))
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#stageModal" data-stage="{{ $next->value }}" data-label="{{ $next->label() }}">Move to {{ $next->label() }}<i class="fa-solid fa-arrow-right ms-2"></i></button>
            @endif
        </x-slot:actions>
    </x-page-head>
    <div class="d-flex align-items-center gap-2 mb-3 mt-n3 reveal"><span class="mono text-muted">{{ $order->number }}</span><span class="text-muted">·</span><x-stage :stage="$order->stage" />
        @if (count($transitions) > 1)
            <div class="dropdown ms-2">
                <button class="btn btn-ghost btn-sm" data-bs-toggle="dropdown">Change stage <i class="fa-solid fa-chevron-down ms-1"></i></button>
                <ul class="dropdown-menu">
                    @foreach ($transitions as $t)
                        <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#stageModal" data-stage="{{ $t->value }}" data-label="{{ $t->label() }}"><span class="status {{ $t->css() }}">{{ $t->label() }}</span></button></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <section class="panel mb-4 reveal d1"><div class="panel-body py-4 px-4"><x-rail :order="$order" /></div></section>

    <div class="row g-4">
        <div class="col-xl-8 reveal d2">
            <nav class="tabs" role="tablist">
                <a href="#t-items" class="active" data-bs-toggle="tab" role="tab">Items &amp; specification</a>
                <a href="#t-drawings" data-bs-toggle="tab" role="tab">Drawings <span class="n">{{ $order->revisions->count() }}</span></a>
                <a href="#t-materials" data-bs-toggle="tab" role="tab">Materials</a>
                <a href="#t-hours" data-bs-toggle="tab" role="tab">Bench hours <span class="n">{{ rtrim(rtrim(number_format($order->loggedHours(), 1), '0'), '.') }}</span></a>
                @if ($showFinance)<a href="#t-payments" data-bs-toggle="tab" role="tab">Payments <span class="n">{{ $order->invoice?->payments->count() ?? 0 }}</span></a>@endif
            </nav>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="t-items" role="tabpanel">
                    <section class="panel mb-4">
                        <div class="table-responsive">
                        <table class="table">
                            <thead><tr><th>Item</th><th>Product line</th><th class="t-right">Qty</th><th class="t-right">Bench h</th>@if($showFinance)<th class="t-right">Unit</th><th class="t-right">Total</th>@endif</tr></thead>
                            <tbody>
                            @foreach ($order->items as $item)
                                <tr><td><div class="fw-medium">{{ $item->description }}</div>@if($item->details)<div class="text-muted small-2">{{ $item->details }}</div>@endif</td>
                                    <td>{{ $item->product?->category?->name ?? 'Custom' }}</td><td class="t-right num">{{ $item->qty }}</td><td class="t-right num">{{ $item->bench_hours }}</td>
                                    @if($showFinance)<td class="t-right num">{{ Money::format($item->unit_price) }}</td><td class="t-right num">{{ Money::format($item->line_total) }}</td>@endif</tr>
                            @endforeach
                            </tbody>
                            @if ($showFinance)
                            <tfoot>
                                <tr><td colspan="5" class="t-right text-muted border-0 pt-3">Subtotal</td><td class="t-right num border-0 pt-3">{{ Money::format($order->subtotal) }}</td></tr>
                                <tr><td colspan="5" class="t-right text-muted border-0 py-1">VAT {{ config('apex.vat_rate') * 100 }}%</td><td class="t-right num border-0 py-1">{{ Money::format($order->vat_amount) }}</td></tr>
                                <tr><td colspan="5" class="t-right fw-semibold border-0">Total, UGX</td><td class="t-right num fw-semibold border-0">{{ Money::format($order->total) }}</td></tr>
                            </tfoot>
                            @endif
                        </table>
                        </div>
                    </section>
                    <section class="panel">
                        <div class="panel-head"><h3>Client specification</h3>@if($order->client_po)<span class="meta">PO {{ $order->client_po }}</span>@endif</div>
                        <div class="panel-body">
                            <dl class="dl">
                                <dt>Site</dt><dd>{{ $order->site_address ?: '—' }}</dd>
                                <dt>Notes</dt><dd style="white-space:pre-line">{{ $order->specification ?: 'No specification notes yet.' }}</dd>
                                <dt>Deposit</dt><dd>{{ $order->deposit_percent }}% · balance {{ strtolower($order->balance_terms) }}</dd>
                            </dl>
                        </div>
                    </section>
                </div>

                <div class="tab-pane fade" id="t-drawings" role="tabpanel">
                    <div class="row g-3">
                        <div class="col-md-6">
                            @php($approved = $order->revisions->firstWhere('status', RevisionStatus::Approved) ?? $order->revisions->first())
                            <div class="drawing" style="height:280px">
                                @include('partials.plan-drawing')
                                <span class="stamp">{{ $approved ? $order->number.' · REV '.$approved->revision.' · '.strtoupper($approved->status->label()) : 'NO DRAWING YET' }}</span>
                            </div>
                            @if ($approved?->file_path)
                                <a href="{{ route('revisions.download', $approved) }}" class="btn btn-line btn-sm mt-2"><i class="fa-solid fa-download me-1"></i>Download rev {{ $approved->revision }}</a>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <section class="panel">
                                <div class="panel-head"><h3>Revision history</h3></div>
                                @forelse ($order->revisions as $r)
                                    <div class="d-flex gap-3 px-3 py-3 {{ $loop->last ? '' : 'border-bottom' }}">
                                        <span class="tag {{ $r->status === RevisionStatus::Approved ? 'solid' : '' }}">{{ $r->revision }}</span>
                                        <div class="flex-grow-1"><div class="fw-medium">{{ $r->title }}</div>
                                            <div class="text-muted small-2">{{ $r->status->label() }} · {{ $r->uploader?->name }} · {{ $r->created_at->format('j M') }}</div>
                                            @if ($r->notes)<div class="small-2 mt-1" style="white-space:pre-line">{{ $r->notes }}</div>@endif</div>
                                        @if ($r->file_path)<a href="{{ route('revisions.download', $r) }}" class="btn btn-ghost btn-sm" aria-label="Download revision {{ $r->revision }}"><i class="fa-solid fa-download"></i></a>@endif
                                    </div>
                                @empty
                                    <x-empty art="sheet" title="No drawings yet" compact>The first revision will appear here once the designer uploads it.</x-empty>
                                @endforelse
                                @can('uploadDesign', $order)
                                    <div class="panel-foot"><a href="#" data-bs-toggle="modal" data-bs-target="#revisionModal"><i class="fa-solid fa-arrow-up-from-bracket me-2"></i>Upload revision {{ $nextRevision }}</a></div>
                                @endcan
                            </section>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="t-materials" role="tabpanel">
                    <section class="panel">
                        <table class="table">
                            <thead><tr><th>Material</th><th class="t-right">Reserved</th><th class="t-right">Free stock</th><th>Status</th></tr></thead>
                            <tbody>
                            @forelse ($order->reservations as $r)
                                <tr><td><x-swatch :name="$r->material->name" class="me-2" />{{ $r->material->name }}</td><td class="t-right num">{{ rtrim(rtrim(number_format($r->qty, 2), '0'), '.') }} {{ $r->material->unit }}</td>
                                    <td class="t-right num">{{ rtrim(rtrim(number_format($r->material->freeQty(), 2), '0'), '.') }}</td>
                                    <td>@if($r->consumed_at)<span class="status s-delivered">Used {{ $r->consumed_at->format('j M') }}</span>@else<span class="status s-ready">Reserved</span>@endif</td></tr>
                            @empty
                                <tr><td colspan="4" class="empty-cell"><x-empty art="drawer" title="Nothing reserved" compact>Materials are reserved from stock when the order's items use standard products.</x-empty></td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </section>
                </div>

                <div class="tab-pane fade" id="t-hours" role="tabpanel">
                    <section class="panel">
                        <div class="panel-body border-bottom">
                            <div class="d-flex mb-2"><span>{{ rtrim(rtrim(number_format($order->loggedHours(), 1), '0'), '.') }} of {{ $order->bench_hours }} estimated hours</span><span class="ms-auto mono small">{{ $order->progressPercent() }}%</span></div>
                            <div class="load"><div class="bar {{ $order->loggedHours() > $order->bench_hours ? 'over' : '' }}"><span style="width:{{ $order->progressPercent() }}%"></span></div></div>
                        </div>
                        @can('logHours', $order)
                            <form method="post" action="{{ route('orders.hours', $order) }}" class="panel-body border-bottom row g-2 align-items-end">
                                @csrf
                                <div class="col-sm-3"><label class="form-label" for="wd">Date</label><input type="date" class="form-control" id="wd" name="work_date" value="{{ today()->toDateString() }}" max="{{ today()->toDateString() }}"></div>
                                <div class="col-sm-2"><label class="form-label" for="hh">Hours</label><input class="form-control num" id="hh" name="hours" inputmode="decimal" placeholder="6.5"></div>
                                <div class="col-sm-5"><label class="form-label" for="hn">Note</label><input class="form-control" id="hn" name="note" placeholder="Optional"></div>
                                <div class="col-sm-2"><button class="btn btn-primary w-100">Log</button></div>
                            </form>
                        @endcan
                        <table class="table">
                            <thead><tr><th>Date</th><th>Craftsman</th><th>Note</th><th class="t-right">Hours</th></tr></thead>
                            <tbody>
                            @forelse ($order->workLogs->sortByDesc('work_date')->take(30) as $w)
                                <tr><td class="num">{{ $w->work_date->format('D j M') }}</td><td>{{ $w->user->name }}</td><td class="text-muted">{{ $w->note }}</td><td class="t-right num">{{ $w->hours }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="empty-cell"><x-empty art="bench" title="No bench hours yet" compact>Hours show up here as the craftsman logs them.</x-empty></td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </section>
                </div>

                @if ($showFinance)
                <div class="tab-pane fade" id="t-payments" role="tabpanel">
                    <section class="panel">
                        <table class="table">
                            <thead><tr><th>Receipt</th><th>Date</th><th>Method</th><th>Reference</th><th class="t-right">Amount</th></tr></thead>
                            <tbody>
                            @forelse ($order->invoice?->payments ?? [] as $p)
                                <tr><td><a class="mono" href="{{ route('payments.pdf', $p) }}">{{ $p->receipt_number }}</a></td><td class="num">{{ $p->paid_at->format('j M Y') }}</td><td>{{ $p->method->label() }}</td><td class="text-muted">{{ $p->reference }}</td><td class="t-right num">{{ Money::format($p->amount) }}</td></tr>
                            @empty
                                <tr><td colspan="5" class="empty-cell"><x-empty art="drawer" :title="$order->invoice ? 'No payments yet' : 'No invoice yet'" compact>{{ $order->invoice ? 'Deposits and balance payments will be listed here.' : 'Accounts will issue the invoice for this order.' }}</x-empty></td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </section>
                </div>
                @endif
            </div>
        </div>

        <aside class="col-xl-4 reveal d3">
            @if ($showFinance)
            <section class="panel mb-4">
                <div class="panel-head"><h3>Balance</h3>@if($order->invoice)<span class="meta mono">{{ $order->invoice->number }}</span>@endif</div>
                <div class="panel-body">
                    @php($inv = $order->invoice)
                    <div class="d-flex align-items-baseline gap-2"><span class="serif" style="font-size:2rem">{{ Money::format($inv ? $inv->balance() : $order->total) }}</span><span class="text-muted">UGX {{ $inv ? 'due' : 'not yet invoiced' }}</span></div>
                    <div class="load my-3"><div class="bar"><span style="width:{{ $order->paidPercent() }}%;background:var(--ok)"></span></div><span class="pct">{{ $order->paidPercent() }}%</span></div>
                    <dl class="dl" style="grid-template-columns:1fr auto">
                        <dt>Order total</dt><dd class="num text-end">{{ Money::format($order->total) }}</dd>
                        <dt>Paid{{ $inv ? ', '.$inv->payments->count().' receipts' : '' }}</dt><dd class="num text-end">{{ Money::format($order->amountPaid()) }}</dd>
                        <dt>Deposit {{ $order->deposit_percent }}%</dt><dd class="num text-end">{{ Money::format(round($order->total * $order->deposit_percent / 100)) }}</dd>
                    </dl>
                </div>
            </section>
            @endif

            <section class="panel mb-4">
                <div class="panel-head"><h3>People</h3>@can('allocate', $order)<div class="tail"><a href="#" class="small" data-bs-toggle="modal" data-bs-target="#allocateModal">Allocate</a></div>@endcan</div>
                <ul class="list-unstyled m-0">
                    <li class="d-flex align-items-center gap-3 px-3 py-2 border-bottom"><span class="avatar">{{ $order->client->initials() }}</span><div><div>{{ $order->client->contact_name ?? $order->client->name }}</div><div class="text-muted small-2">Client{{ $order->client->contact_role ? ' · '.$order->client->contact_role : '' }}</div></div>
                        @if ($order->client->phone)<a class="ms-auto btn btn-ghost btn-sm" href="tel:{{ $order->client->phone }}" title="{{ $order->client->phone }}"><i class="fa-solid fa-phone"></i></a>@endif</li>
                    <li class="d-flex align-items-center gap-3 px-3 py-2 border-bottom"><span class="avatar">{{ $order->salesAgent->initials() }}</span><div><div>{{ $order->salesAgent->name }}</div><div class="text-muted small-2">Sales manager</div></div></li>
                    <li class="d-flex align-items-center gap-3 px-3 py-2 border-bottom"><span class="avatar">{{ $order->designer?->initials() ?? '—' }}</span><div><div>{{ $order->designer?->name ?? 'No designer yet' }}</div><div class="text-muted small-2">Designer</div></div></li>
                    <li class="d-flex align-items-center gap-3 px-3 py-2"><span class="avatar">{{ $order->craftsman?->initials() ?? '—' }}</span><div><div>{{ $order->craftsman?->name ?? 'Not allocated' }}</div>
                        <div class="text-muted small-2">Craftsman{{ $order->craftsman?->team ? ' · '.$order->craftsman->team : '' }}@if($order->production_start) · bench {{ $order->production_start->format('j M') }}–{{ ($order->production_end ?? $order->due_date)->format('j M') }}@endif</div></div></li>
                </ul>
            </section>

            <section class="panel">
                <div class="panel-head"><h3>Activity</h3></div>
                <div class="panel-body">
                    <ul class="timeline">
                        @foreach ($order->activities->take(12) as $a)
                            <li><span class="dot {{ $loop->first ? 'fill' : '' }}"></span><div class="t"><strong>{{ $a->user?->name ?? 'System' }}</strong> {{ $a->body }}</div><div class="w">{{ $a->created_at->format('d M · H:i') }}</div></li>
                        @endforeach
                    </ul>
                </div>
                <form class="panel-foot" method="post" action="{{ route('orders.notes', $order) }}">@csrf
                    <div class="input-group"><input class="form-control" name="body" placeholder="Add a note for the team" required maxlength="255" aria-label="Note"><button class="btn btn-line">Post</button></div>
                </form>
            </section>
        </aside>
    </div>

    @push('modals')
    <div class="modal fade" id="stageModal" tabindex="-1" aria-labelledby="stageTitle">
        <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="{{ route('orders.stage', $order) }}">@csrf @method('patch')
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem" id="stageTitle">Move order</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <input type="hidden" name="stage" id="stageInput">
                <p class="text-muted">The client sees the new status in their portal.</p>
                <label class="form-label" for="stageNote">Note</label>
                <textarea class="form-control" id="stageNote" name="note" rows="2" maxlength="200" placeholder="Optional"></textarea>
            </div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Confirm</button></div>
        </form></div>
    </div>
    @can('allocate', $order)
    <div class="modal fade" id="allocateModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="{{ route('orders.allocate', $order) }}">@csrf @method('patch')
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Allocate production</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body row g-3">
                <div class="col-6"><label class="form-label">Designer</label><select class="form-select" name="designer_id"><option value="">—</option>@foreach($designers as $d)<option value="{{ $d->id }}" @selected($order->designer_id === $d->id)>{{ $d->name }}</option>@endforeach</select></div>
                <div class="col-6"><label class="form-label">Craftsman</label><select class="form-select" name="craftsman_id"><option value="">—</option>@foreach($craftsmen as $c)<option value="{{ $c->id }}" @selected($order->craftsman_id === $c->id)>{{ $c->name }} · {{ $c->team }}</option>@endforeach</select></div>
                <div class="col-6"><label class="form-label">Bench start</label><input type="date" class="form-control" name="production_start" value="{{ $order->production_start?->toDateString() }}"></div>
                <div class="col-6"><label class="form-label">Bench end</label><input type="date" class="form-control" name="production_end" value="{{ $order->production_end?->toDateString() }}"></div>
                <div class="col-12 form-text">{{ $order->bench_hours }} bench hours estimated. Check the <a href="{{ route('schedule.index') }}">schedule</a> for free benches.</div>
            </div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save</button></div>
        </form></div>
    </div>
    @endcan
    @can('uploadDesign', $order)
    <div class="modal fade" id="revisionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="{{ route('revisions.store', $order) }}" enctype="multipart/form-data">@csrf
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Upload revision {{ $nextRevision }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <label class="form-label">What changed</label><input class="form-control mb-3" name="title" required maxlength="160" placeholder="e.g. Cable ports moved to centre">
                <label class="form-label">Drawing file</label><input type="file" class="form-control mb-1" name="file" required accept=".pdf,.png,.jpg,.jpeg,.dwg,.dxf,.skp">
                <div class="form-text mb-3">PDF, image, DWG, DXF or SketchUp, up to 20 MB. Stored privately.</div>
                <label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="2"></textarea>
            </div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Upload</button></div>
        </form></div>
    </div>
    @endcan
    @can('cancel', $order)
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="{{ route('orders.cancel', $order) }}">@csrf
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Cancel {{ $order->number }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body"><p class="text-muted">Reserved materials go back to free stock. This cannot be undone.</p>
                <label class="form-label">Reason</label><input class="form-control" name="reason" required maxlength="200"></div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Keep order</button><button class="btn btn-outline-danger">Cancel order</button></div>
        </form></div>
    </div>
    @endcan
    @if ($u->can('create', [App\Models\Invoice::class, $order]))
    <div class="modal fade" id="invoiceModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="{{ route('invoices.store', $order) }}">@csrf
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Generate invoice</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <p class="text-muted">Invoice for the full order value of UGX {{ Money::format($order->total) }} including VAT. Deposit and balance payments are recorded against it.</p>
                <label class="form-label">Balance due</label><input type="date" class="form-control mb-3" name="due_at" value="{{ $order->due_date->max(today())->toDateString() }}" required>
                <label class="form-label">Notes on invoice</label><textarea class="form-control" name="notes" rows="2"></textarea>
            </div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Issue invoice</button></div>
        </form></div>
    </div>
    @endif
    @endpush
</x-app-layout>
