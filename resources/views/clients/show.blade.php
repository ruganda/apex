@php use App\Support\Money; @endphp
<x-app-layout :title="$client->name" :crumbs="[['Clients', route('clients.index')], $client->name]">
    <x-page-head :title="$client->name" :lead="collect([$client->address, $client->tin ? 'TIN '.$client->tin : null])->filter()->implode(' · ')">
        <x-slot:actions>
            @if ($canManage)<a href="{{ route('clients.edit', $client) }}" class="btn btn-line"><i class="fa-regular fa-pen-to-square me-2"></i>Edit</a>@endif
            @can('orders.create')<a href="{{ route('orders.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>New order</a>@endcan
        </x-slot:actions>
    </x-page-head>
    <div class="row g-4">
        <div class="col-xl-8 reveal d1">
            <section class="panel mb-4">
                <div class="panel-head"><h2>Orders</h2><span class="meta">{{ $orders->total() }}</span></div>
                <table class="table table-hover">
                    <thead><tr><th>Order</th><th>Stage</th>@can('invoices.view')<th class="t-right">Value</th>@endcan<th class="t-right">Due</th></tr></thead>
                    <tbody>
                    @forelse ($orders as $o)
                        <tr><td><a class="row-link mono" href="{{ route('orders.show', $o) }}">{{ $o->number }}</a><div class="small-2 text-muted">{{ $o->title }}</div></td><td><x-stage :stage="$o->stage" /></td>
                            @can('invoices.view')<td class="t-right num">{{ Money::format($o->total) }}</td>@endcan<td class="t-right num">{{ $o->due_date->format('j M Y') }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="empty-cell"><x-empty art="drawer" title="No orders yet" compact>When this client places an order it will show up here.</x-empty></td></tr>
                    @endforelse
                    </tbody>
                </table>
                <x-pager :paginator="$orders" noun="orders" />
            </section>
            @if ($invoices->isNotEmpty())
            <section class="panel">
                <div class="panel-head"><h2>Recent invoices</h2></div>
                <table class="table">
                    <thead><tr><th>Invoice</th><th>Status</th><th class="t-right">Total</th><th class="t-right">Balance</th></tr></thead>
                    <tbody>@foreach ($invoices as $i)<tr><td><a class="mono" href="{{ route('invoices.show', $i) }}">{{ $i->number }}</a></td><td><span class="status {{ $i->isOverdue() ? 's-overdue' : $i->status->css() }}">{{ $i->isOverdue() ? 'Overdue' : $i->status->label() }}</span></td><td class="t-right num">{{ Money::format($i->total) }}</td><td class="t-right num">{{ Money::format($i->balance()) }}</td></tr>@endforeach</tbody>
                </table>
            </section>
            @endif
        </div>
        <aside class="col-xl-4 reveal d2">
            <section class="panel mb-4">
                <div class="panel-head"><h3>Contact</h3></div>
                <div class="panel-body"><dl class="dl" style="grid-template-columns:80px 1fr">
                    <dt>Name</dt><dd>{{ $client->contact_name ?? '—' }}<div class="small-2 text-muted">{{ $client->contact_role }}</div></dd>
                    <dt>Email</dt><dd>{{ $client->email ?? '—' }}</dd><dt>Phone</dt><dd>{{ $client->phone ?? '—' }}</dd>
                </dl>@if($client->notes)<p class="small mt-3 mb-0" style="white-space:pre-line">{{ $client->notes }}</p>@endif</div>
            </section>
            <section class="panel">
                <div class="panel-head"><h3>Portal access</h3></div>
                @forelse ($portalUsers as $pu)
                    <div class="d-flex align-items-center gap-2 px-3 py-2 border-bottom"><span class="avatar sm">{{ $pu->initials() }}</span><div><div>{{ $pu->name }}</div><div class="small-2 text-muted">{{ $pu->email }} · {{ $pu->last_seen_at ? 'last seen '.$pu->last_seen_at->diffForHumans() : 'never signed in' }}</div></div></div>
                @empty
                    <div class="px-3 py-3 small text-muted">Nobody at {{ $client->name }} can sign in yet.</div>
                @endforelse
                @if ($canManage)
                <form method="post" action="{{ route('clients.invite', $client) }}" class="panel-body">@csrf
                    <div class="small fw-medium mb-2">Give a contact portal access</div>
                    <input class="form-control mb-2" name="name" placeholder="Name" value="{{ old('name', $client->contact_name) }}" required aria-label="Contact name">
                    <input class="form-control mb-2" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required aria-label="Contact email">
                    <button class="btn btn-line w-100">Create login and email a link</button>
                    <div class="form-text">They can see only {{ $client->name }}'s orders, invoices, receipts and drawings.</div>
                </form>
                @endif
            </section>
        </aside>
    </div>
</x-app-layout>
