<x-app-layout title="Materials" :crumbs="['Operations', 'Materials']">
    <x-page-head title="Materials" lead="Stock on hand, what is reserved for open orders, and what is free to promise.">
        <x-slot:actions>
            @if ($canManage)<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newMaterial"><i class="fa-solid fa-plus me-2"></i>Add material</button>@endif
        </x-slot:actions>
    </x-page-head>
    @error('material')<div class="alert alert-danger">{{ $message }}</div>@enderror
    <section class="panel reveal d1">
        <form class="filterbar" method="get" data-autosubmit>
            <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Material or SKU" aria-label="Search materials"></div>
            <a class="chip {{ request('filter') !== 'low' ? 'on' : '' }}" href="{{ route('materials.index', ['q' => request('q')]) }}">All</a>
            <a class="chip {{ request('filter') === 'low' ? 'on' : '' }}" href="{{ route('materials.index', ['q' => request('q'), 'filter' => 'low']) }}">At or below reorder level <span class="n">{{ $lowCount }}</span></a>
        </form>
        <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Material</th><th>SKU</th><th class="t-right">In stock</th><th class="t-right">Reserved</th><th class="t-right">Free</th><th style="width:180px">Free vs. reorder level</th><th class="t-right">Orders</th>@if($canManage)<th></th>@endif</tr></thead>
            <tbody>
            @php($fmt = fn ($n) => rtrim(rtrim(number_format($n, 2), '0'), '.'))
            @forelse ($materials as $m)
                @php($pct = $m->reorder_level > 0 ? min(100, $m->freeQty() / ($m->reorder_level * 3) * 100) : 100)
                <tr>
                    <td class="fw-medium"><x-swatch :name="$m->name" class="lg me-2 align-middle" />{{ $m->name }}</td><td class="mono small text-muted">{{ $m->sku }}</td>
                    <td class="t-right num">{{ $fmt($m->stock_qty) }} <span class="text-muted small-2">{{ $m->unit }}</span></td>
                    <td class="t-right num">{{ $fmt($m->reserved_qty) }}</td>
                    <td class="t-right num fw-semibold {{ $m->isLow() ? 'text-danger' : '' }}">{{ $fmt($m->freeQty()) }}</td>
                    <td><div class="load"><div class="bar {{ $m->isLow() ? 'over' : ($pct < 50 ? 'hi' : '') }}"><span style="width:{{ $pct }}%"></span></div></div>
                        <div class="small-2 text-muted">reorder at {{ $fmt($m->reorder_level) }}</div></td>
                    <td class="t-right num">{{ $m->open_reservations }}</td>
                    @if ($canManage)
                    <td class="t-right">
                        <div class="d-inline-flex gap-1">
                        <button class="btn btn-line btn-sm" data-bs-toggle="collapse" data-bs-target="#adj{{ $m->id }}" aria-expanded="false">Adjust</button>
                        <button type="button" class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#editMaterial{{ $m->id }}" aria-label="Edit {{ $m->name }}"><i class="fa-regular fa-pen-to-square"></i></button>
                        <form method="post" action="{{ route('materials.destroy', $m) }}" onsubmit="return confirm('Delete {{ $m->name }}? This only works while it has no reservation history and is not used in a product.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-ghost btn-sm" aria-label="Delete {{ $m->name }}" title="Delete"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @if ($canManage)
                <tr class="collapse" id="adj{{ $m->id }}"><td colspan="8" class="bg-body-tertiary">
                    <form method="post" action="{{ route('materials.adjust', $m) }}" class="row g-2 align-items-end">@csrf @method('patch')
                        <div class="col-sm-3"><label class="form-label">Change ({{ $m->unit }})</label><input class="form-control form-control-sm num" name="change" placeholder="+50 received or −2 written off" required></div>
                        <div class="col-sm-3"><label class="form-label">Reorder level</label><input class="form-control form-control-sm num" name="reorder_level" value="{{ $fmt($m->reorder_level) }}"></div>
                        <div class="col-sm-2"><button class="btn btn-primary btn-sm">Save</button></div>
                    </form>
                </td></tr>
                @push('modals')
                <div class="modal fade" id="editMaterial{{ $m->id }}" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="{{ route('materials.update', $m) }}">@csrf @method('PUT')
                    <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Edit material</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body row g-3">
                        <div class="col-8"><label class="form-label">Name</label><input class="form-control" name="name" value="{{ $m->name }}" required></div>
                        <div class="col-4"><label class="form-label">SKU</label><input class="form-control" name="sku" value="{{ $m->sku }}" required></div>
                        <div class="col-4"><label class="form-label">Unit</label><input class="form-control" name="unit" value="{{ $m->unit }}" required></div>
                        <div class="col-8"><label class="form-label">Unit cost, UGX</label><input class="form-control num" name="unit_cost" value="{{ $m->unit_cost }}"></div>
                    </div>
                    <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save</button></div>
                </form></div></div>
                @endpush
                @endif
            @empty
                <tr><td colspan="8" class="empty-cell"><x-empty art="search" title="No materials match">Search by name (walnut, mesh) or by SKU.</x-empty></td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </section>

    @if ($canManage)
    @push('modals')
    <div class="modal fade" id="newMaterial" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="{{ route('materials.store') }}">@csrf
        <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Add material</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body row g-3">
            <div class="col-8"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
            <div class="col-4"><label class="form-label">SKU</label><input class="form-control" name="sku" required></div>
            <div class="col-4"><label class="form-label">Unit</label><input class="form-control" name="unit" placeholder="m², pc, sheet" required></div>
            <div class="col-4"><label class="form-label">Opening stock</label><input class="form-control num" name="stock_qty" value="0" required></div>
            <div class="col-4"><label class="form-label">Reorder level</label><input class="form-control num" name="reorder_level" value="0" required></div>
            <div class="col-6"><label class="form-label">Unit cost, UGX</label><input class="form-control num" name="unit_cost"></div>
        </div>
        <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Add</button></div>
    </form></div></div>
    @endpush
    @endif
</x-app-layout>
