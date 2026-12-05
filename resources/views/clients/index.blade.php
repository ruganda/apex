@php use App\Support\Money; @endphp
<x-app-layout title="Clients" :crumbs="['Directory', 'Clients']">
    <x-page-head title="Clients" :lead="$clients->total().' client accounts.'">
        <x-slot:actions>@if ($canManage)<a href="{{ route('clients.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Add client</a>@endif</x-slot:actions>
    </x-page-head>
    <section class="panel reveal d1">
        <form class="filterbar" method="get" data-autosubmit>
            <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Client, contact or email" aria-label="Search clients"></div>
            @if ($canManage)
                <div class="btn-group ms-auto" role="group">
                    <a href="{{ request()->fullUrlWithQuery(['trashed' => null]) }}" class="btn btn-sm {{ $trashed ? 'btn-line' : 'btn-primary' }}">Active</a>
                    <a href="{{ request()->fullUrlWithQuery(['trashed' => 1]) }}" class="btn btn-sm {{ $trashed ? 'btn-primary' : 'btn-line' }}">Deleted</a>
                </div>
            @endif
            <select class="form-select {{ $canManage ? '' : 'ms-auto' }}" style="max-width:180px" name="sort" aria-label="Sort"><option value="">A–Z</option><option value="recent" @selected(request('sort') === 'recent')>Newest first</option></select>
        </form>
        @if ($clients->isEmpty())
            <x-empty art="search" title="{{ $trashed ? 'No deleted clients' : 'No clients match' }}">{{ $trashed ? 'Clients you delete will show up here, ready to restore.' : 'Try part of the name, or search by the contact person instead.' }}</x-empty>
        @else
        <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Client</th><th>Contact</th><th>Phone</th><th class="t-right">Orders</th><th class="t-right">Open</th>@can('invoices.view')<th class="t-right">Outstanding, UGX</th>@endcan @if ($canManage)<th class="t-right">Actions</th>@endif</tr></thead>
            <tbody>
            @foreach ($clients as $c)
                <tr><td><div class="d-flex align-items-center gap-2"><span class="avatar sm">{{ $c->initials() }}</span>
                    @if ($trashed)<span class="text-muted">{{ $c->name }}</span>@else<a class="row-link" href="{{ route('clients.show', $c) }}">{{ $c->name }}</a>@endif
                    </div></td>
                    <td>{{ $c->contact_name }}<div class="small-2 text-muted">{{ $c->contact_role }}</div></td>
                    <td class="num small">{{ $c->phone }}</td>
                    <td class="t-right num">{{ $c->orders_count }}</td><td class="t-right num">{{ $c->open_orders_count }}</td>
                    @can('invoices.view')<td class="t-right num {{ $c->outstanding ? 'fw-semibold' : 'text-muted' }}">{{ Money::format($c->outstanding) }}</td>@endcan
                    @if ($canManage)
                        <td class="t-right">
                            <div class="d-inline-flex gap-1">
                            @if ($trashed)
                                <form method="post" action="{{ route('clients.restore', $c) }}" onsubmit="return confirm('Restore {{ $c->name }}?')">@csrf<button class="btn btn-sm btn-line" aria-label="Restore {{ $c->name }}" title="Restore"><i class="fa-solid fa-rotate-left"></i></button></form>
                            @else
                                <a href="{{ route('clients.edit', $c) }}" class="btn btn-sm btn-line" aria-label="Edit {{ $c->name }}" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form method="post" action="{{ route('clients.destroy', $c) }}" onsubmit="return confirm('Delete {{ $c->name }}? This can be restored later from the Deleted filter.')">@csrf @method('DELETE')<button class="btn btn-sm btn-line" aria-label="Delete {{ $c->name }}" title="Delete"><i class="fa-solid fa-trash-can"></i></button></form>
                            @endif
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        @endif
        <x-pager :paginator="$clients" noun="clients" />
    </section>
</x-app-layout>
