@php use App\Enums\OrderStage; use App\Support\Money; $f = request()->only(['q', 'stage', 'agent', 'due', 'category']); @endphp
<x-app-layout title="Orders" :crumbs="['Operations', 'Orders']">
    <x-page-head title="Orders" :lead="$total.' orders you can see. Filters stay in the address bar, so a filtered view can be shared.'">
        <x-slot:actions>
            <a href="{{ route('orders.export', request()->query()) }}" class="btn btn-line"><i class="fa-solid fa-file-csv me-2"></i>Export view</a>
            @can('create', App\Models\Order::class)
                <a href="{{ route('orders.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>New order</a>
            @endcan
        </x-slot:actions>
    </x-page-head>

    <section class="panel reveal d1">
        <form class="filterbar" method="get" data-autosubmit>
            @if (request('stage'))<input type="hidden" name="stage" value="{{ request('stage') }}">@endif
            <div class="search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Order number, client or item" aria-label="Search orders">
            </div>
            @if ($agents->count() > 1 && auth()->user()->can('orders.view-all'))
                <select class="form-select" name="agent" aria-label="Sales agent">
                    <option value="">All sales agents</option>
                    @foreach ($agents as $a)<option value="{{ $a->id }}" @selected(request('agent') == $a->id)>{{ $a->name }}</option>@endforeach
                </select>
            @endif
            <select class="form-select" name="due" aria-label="Due date">
                <option value="">Any due date</option>
                <option value="week" @selected(request('due') === 'week')>Due this week</option>
                <option value="overdue" @selected(request('due') === 'overdue')>Overdue</option>
                <option value="month" @selected(request('due') === 'month')>Next 30 days</option>
            </select>
            <select class="form-select" name="category" aria-label="Product line">
                <option value="">All product lines</option>
                @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
            </select>
            @if (array_filter($f))<a href="{{ route('orders.index') }}" class="btn btn-ghost btn-sm ms-auto"><i class="fa-solid fa-rotate-left me-1"></i>Reset</a>@endif
        </form>
        <div class="filterbar" style="gap:6px">
            <a class="chip {{ ! request('stage') ? 'on' : '' }}" href="{{ route('orders.index', array_merge($f, ['stage' => null])) }}">All <span class="n">{{ $total }}</span></a>
            @foreach (array_merge(OrderStage::pipeline(), [OrderStage::Cancelled]) as $s)
                @if (($counts[$s->value] ?? 0) > 0 || $s->isOpen())
                    <a class="chip {{ request('stage') === $s->value ? 'on' : '' }}" href="{{ route('orders.index', array_merge($f, ['stage' => $s->value])) }}">{{ $s->shortLabel() }} <span class="n">{{ $counts[$s->value] ?? 0 }}</span></a>
                @endif
            @endforeach
        </div>

        @if ($orders->isEmpty())
            <x-empty art="search" title="No orders match these filters">Loosen a filter, or <a href="{{ route('orders.index') }}">start again with all orders</a>.</x-empty>
        @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                <tr>
                    @php($sortLink = fn ($col) => route('orders.index', array_merge(request()->query(), ['sort' => $col, 'dir' => request('sort') === $col && request('dir') === 'desc' ? 'asc' : 'desc'])))
                    <th class="sort"><a class="text-reset" href="{{ $sortLink('number') }}">Order @if(request('sort') === 'number')<i class="fa-solid fa-arrow-{{ request('dir') === 'asc' ? 'up' : 'down' }}"></i>@endif</a></th>
                    <th>Client</th>
                    <th>Agent</th>
                    <th>Stage</th>
                    @if ($showFinance)
                        <th class="t-right sort"><a class="text-reset" href="{{ $sortLink('total') }}">Value @if(request('sort') === 'total')<i class="fa-solid fa-arrow-{{ request('dir') === 'asc' ? 'up' : 'down' }}"></i>@endif</a></th>
                        <th class="t-right">Paid</th>
                    @endif
                    <th class="t-right sort"><a class="text-reset" href="{{ $sortLink('due_date') }}">Due @if(request('sort') === 'due_date')<i class="fa-solid fa-arrow-{{ request('dir') === 'asc' ? 'up' : 'down' }}"></i>@endif</a></th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($orders as $o)
                    <tr>
                        <td><a class="row-link mono" href="{{ route('orders.show', $o) }}">{{ $o->number }}</a><div class="text-muted small-2">{{ $o->title }}</div></td>
                        <td>{{ $o->client->name }}</td>
                        <td><span class="avatar sm" title="{{ $o->salesAgent->name }}">{{ $o->salesAgent->initials() }}</span></td>
                        <td><x-stage :stage="$o->stage" /></td>
                        @if ($showFinance)
                            <td class="t-right num">{{ Money::format($o->total) }}</td>
                            <td class="t-right num text-muted">{{ $o->paidPercent() }}%</td>
                        @endif
                        <td class="t-right num {{ $o->isLate() ? 'text-danger' : ($o->stage->isOpen() ? '' : 'text-muted') }}">{{ $o->due_date->format('j M') }}</td>
                        <td class="t-right">
                            <div class="d-inline-flex gap-1">
                            @can('update', $o)
                                <a href="{{ route('orders.edit', $o) }}" class="btn btn-ghost btn-sm" aria-label="Edit {{ $o->number }}"><i class="fa-regular fa-pen-to-square"></i></a>
                            @endcan
                            @can('cancel', $o)
                                <button type="button" class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#cancelOrder{{ $o->id }}" aria-label="Cancel {{ $o->number }}" title="Cancel"><i class="fa-solid fa-ban"></i></button>
                            @endcan
                            </div>
                        </td>
                    </tr>
                    @can('cancel', $o)
                    @push('modals')
                    <div class="modal fade" id="cancelOrder{{ $o->id }}" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="{{ route('orders.cancel', $o) }}">@csrf
                        <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Cancel {{ $o->number }}?</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                        <div class="modal-body">
                            <p class="text-muted">Reserved materials will be released. This cannot be undone.</p>
                            <label class="form-label">Reason</label>
                            <textarea class="form-control" name="reason" rows="2" maxlength="200" required></textarea>
                        </div>
                        <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Keep order</button><button class="btn btn-primary">Cancel order</button></div>
                    </form></div></div>
                    @endpush
                    @endcan
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
        <x-pager :paginator="$orders" noun="orders" />
    </section>
</x-app-layout>
