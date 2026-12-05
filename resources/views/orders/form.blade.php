@php
    use App\Support\Money;
    $editing = $order->exists;
    $productJson = $products->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'code' => $p->code, 'price' => $p->base_price, 'hours' => $p->bench_hours, 'description' => $p->description, 'category' => $p->category->name])->values();
    $selectedClient = $clients->firstWhere('id', old('client_id', $order->client_id));
@endphp
<x-app-layout :title="$editing ? 'Edit '.$order->number : 'New order'" :crumbs="[['Orders', route('orders.index')], $editing ? $order->number : 'New order']">
    <form method="post" action="{{ $editing ? route('orders.update', $order) : route('orders.store') }}" id="orderForm"
          data-feasibility="{{ route('ajax.feasibility') }}" data-clients="{{ route('ajax.clients') }}" data-order="{{ $order->number }}">
        @csrf @if ($editing) @method('put') @endif
        <script type="application/json" id="productData">@json($productJson)</script>

        <x-page-head :title="$editing ? 'Edit '.$order->number : 'New order'"
            lead="Materials and bench capacity are checked as you fill this in. Orders that exceed capacity need operations sign-off.">
            <x-slot:actions>
                <a href="{{ $editing ? route('orders.show', $order) : route('orders.index') }}" class="btn btn-ghost">Cancel</a>
                <button class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create order' }}</button>
            </x-slot:actions>
        </x-page-head>

        <div class="row g-5">
            <div class="col-xl-8 reveal d1">
                <div class="field-section">
                    <div class="about"><h3>Client</h3><p>Start typing to find a client. New clients are added under Clients.</p></div>
                    <div>
                        <div class="position-relative mb-3">
                            <label class="form-label" for="clientSearch">Client</label>
                            <input class="form-control @error('client_id') is-invalid @enderror" id="clientSearch" value="{{ $selectedClient?->name }}" autocomplete="off" placeholder="Search clients" role="combobox" aria-expanded="false" aria-controls="clientSuggest">
                            <input type="hidden" name="client_id" id="clientId" value="{{ old('client_id', $order->client_id) }}">
                            <div class="suggest" id="clientSuggest" role="listbox"></div>
                            <x-input-error :messages="$errors->get('client_id')" />
                            @can('clients.manage')<div class="form-text">Not listed? <a href="{{ route('clients.create') }}" target="_blank">Add a client</a> in a new tab.</div>@endcan
                        </div>
                        <div class="row g-3">
                            <div class="col-md-8"><label class="form-label" for="title">Order title</label>
                                <input class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $order->title) }}" placeholder="e.g. Executive boardroom set" required>
                                <x-input-error :messages="$errors->get('title')" /></div>
                            <div class="col-md-4"><label class="form-label" for="client_po">Client PO number</label>
                                <input class="form-control" id="client_po" name="client_po" value="{{ old('client_po', $order->client_po) }}" placeholder="Optional"></div>
                        </div>
                    </div>
                </div>

                <div class="field-section wide">
                    <div class="about"><h3>Items</h3><p>Prices and bench hours come from the product line. Leave product empty for a custom item.</p></div>
                    <div>
                        <section class="panel">
                            <div class="table-responsive">
                            <table class="table" id="lineItems" style="table-layout:fixed;min-width:600px">
                                <thead><tr><th>Item</th><th class="t-right" style="width:84px">Qty</th><th class="t-right" style="width:130px">Unit, UGX</th><th class="t-right" style="width:84px">Bench h</th><th class="t-right" style="width:120px">Line total</th><th style="width:44px"></th></tr></thead>
                                <tbody>
                                @foreach ($items as $i => $item)
                                    @include('orders.partials.item-row', ['i' => $i, 'item' => $item])
                                @endforeach
                                </tbody>
                            </table>
                            </div>
                            <template id="itemRowTpl">@include('orders.partials.item-row', ['i' => '__I__', 'item' => []])</template>
                            <div class="panel-foot d-flex">
                                <button type="button" class="btn btn-ghost btn-sm" id="addItem"><i class="fa-solid fa-plus me-2"></i>Add item</button>
                                <span class="ms-auto text-muted">Subtotal <span class="num text-body fw-semibold ms-2" id="subtotal">—</span>
                                    <span class="ms-3">incl. VAT <span class="num text-body ms-2" id="grandTotal">—</span></span></span>
                            </div>
                        </section>
                        <x-input-error :messages="$errors->get('items')" />
                    </div>
                </div>

                <div class="field-section">
                    <div class="about"><h3>Delivery</h3><p>The requested date is tested against bench availability.</p></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="dueDate">Requested delivery</label>
                            <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="dueDate" name="due_date" value="{{ old('due_date', $order->due_date?->toDateString()) }}" required>
                            <x-input-error :messages="$errors->get('due_date')" /></div>
                        <div class="col-md-6"><label class="form-label" for="site">Site</label>
                            <input class="form-control" id="site" name="site_address" value="{{ old('site_address', $order->site_address) }}"></div>
                        <div class="col-12"><label class="form-label" for="spec">Specification notes</label>
                            <textarea class="form-control" id="spec" name="specification" rows="4" placeholder="Room dimensions, finishes, access restrictions…">{{ old('specification', $order->specification) }}</textarea></div>
                    </div>
                </div>

                <div class="field-section">
                    <div class="about"><h3>Payment terms</h3><p>Accounts raise the invoice from the order once it is booked.</p></div>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label" for="dep">Deposit</label>
                            <div class="input-group"><input class="form-control text-end num" id="dep" name="deposit_percent" value="{{ old('deposit_percent', $order->deposit_percent) }}" inputmode="numeric"><span class="input-group-text">%</span></div></div>
                        <div class="col-md-4"><label class="form-label" for="terms">Balance due</label>
                            <select class="form-select" id="terms" name="balance_terms">
                                @foreach (['On delivery', 'Net 30 after delivery', 'Net 60 after delivery'] as $t)<option @selected(old('balance_terms', $order->balance_terms) === $t)>{{ $t }}</option>@endforeach
                            </select></div>
                        @if ($canPickAgent)
                        <div class="col-md-4"><label class="form-label" for="agent">Sales agent</label>
                            <select class="form-select" id="agent" name="sales_agent_id">
                                <option value="">Me ({{ auth()->user()->name }})</option>
                                @foreach ($agents as $a)<option value="{{ $a->id }}" @selected(old('sales_agent_id', $order->sales_agent_id) == $a->id)>{{ $a->name }}</option>@endforeach
                            </select></div>
                        @endif
                    </div>
                </div>
            </div>

            <aside class="col-xl-4 reveal d2">
                <div class="position-sticky" style="top:80px">
                    <section class="panel" id="feasibility" aria-live="polite">
                        <div class="panel-head"><h3>Can we take this order?</h3><span class="live ms-auto" id="feasStamp">waiting</span></div>
                        <div class="panel-body pb-2">
                            <div class="eyebrow mb-1">Materials</div>
                            <div id="matRows"><div class="text-muted small py-2">Add items to see material needs.</div></div>
                            <div class="eyebrow mt-3 mb-2">Bench capacity</div>
                            <div id="capBox" class="small text-muted">Pick a delivery date.</div>
                            <div class="callout mt-3 mb-3" id="verdict" style="display:none"></div>
                        </div>
                        <div class="panel-foot d-flex align-items-center">
                            <span class="text-muted">Earliest safe date</span><a href="#" class="num ms-auto fw-semibold" id="earliest" data-date="">—</a>
                        </div>
                    </section>
                    @if ($canOverride && ! $editing)
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="override_capacity" value="1" id="override" @checked(old('override_capacity'))>
                            <label class="form-check-label small" for="override">Book even if over capacity (operations override, logged)</label>
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </form>
</x-app-layout>
