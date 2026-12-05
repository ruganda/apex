@php use App\Support\Money; @endphp
<x-app-layout title="Product lines" :crumbs="['Directory', 'Product lines']">
    <x-page-head title="Product lines" lead="Categories, standard products, their prices, bench-hour estimates and bills of materials.">
        <x-slot:actions><a href="{{ route('products.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Add product</a></x-slot:actions>
    </x-page-head>
    <div class="row g-4">
        <div class="col-xl-3 reveal d1">
            <nav class="panel rep-list mb-3">
                <a href="{{ route('catalogue.index') }}" class="{{ request('category') ? '' : 'on' }}"><div class="fw-medium">All product lines</div><div class="d">{{ $categories->sum('products_count') }} products</div></a>
                @foreach ($categories as $c)
                    <div class="rep-row {{ request('category') == $c->id ? 'on' : '' }}">
                        <a href="{{ route('catalogue.index', ['category' => $c->id]) }}" class="stretched-link"><div class="fw-medium">{{ $c->name }}</div><div class="d">{{ $c->products_count }} products · {{ $c->description }}</div></a>
                        <div class="rep-row-actions">
                            <button type="button" class="btn btn-ghost btn-sm" data-bs-toggle="collapse" data-bs-target="#cat-edit-{{ $c->id }}" aria-label="Edit {{ $c->name }}"><i class="fa-regular fa-pen-to-square"></i></button>
                            <form method="post" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Delete {{ $c->name }}? This only works while it has no products in it.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-ghost btn-sm" aria-label="Delete {{ $c->name }}" title="Delete"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="collapse rep-edit" id="cat-edit-{{ $c->id }}">
                        <form method="post" action="{{ route('categories.update', $c) }}">
                            @csrf @method('PUT')
                            <input class="form-control form-control-sm mb-2" name="name" value="{{ old('name', $c->name) }}" placeholder="Name" required aria-label="Name">
                            <input class="form-control form-control-sm mb-2" name="description" value="{{ old('description', $c->description) }}" placeholder="Short description" aria-label="Description">
                            <button class="btn btn-line btn-sm w-100">Save changes</button>
                        </form>
                    </div>
                @endforeach
            </nav>
            @error('category')<div class="alert alert-danger small py-2 px-3">{{ $message }}</div>@enderror
            <form method="post" action="{{ route('categories.store') }}" class="panel panel-body">@csrf
                <div class="small fw-medium mb-2">New product line</div>
                <input class="form-control mb-2" name="name" placeholder="Name" required aria-label="Name">
                <input class="form-control mb-2" name="description" placeholder="Short description" aria-label="Description">
                <button class="btn btn-line w-100">Add</button>
            </form>
        </div>
        <div class="col-xl-9 reveal d2">
            <section class="panel">
                <form class="filterbar" method="get" data-autosubmit>
                    @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                    <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Product or code" aria-label="Search products"></div>
                </form>
                <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Product</th><th>Line</th><th class="t-right">Base price, UGX</th><th class="t-right">Bench h</th><th>Materials</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($products as $p)
                        <tr class="{{ $p->is_active ? '' : 'text-muted' }}"><td><div class="fw-medium">{{ $p->name }} @unless($p->is_active)<span class="tag ms-1">inactive</span>@endunless</div><div class="small-2 text-muted"><span class="mono">{{ $p->code }}</span> · {{ $p->description }}</div></td>
                            <td>{{ $p->category->name }}</td><td class="t-right num">{{ Money::format($p->base_price) }}</td><td class="t-right num">{{ $p->bench_hours }}</td>
                            <td class="small-2 text-muted">@forelse ($p->materials as $m)<span class="text-nowrap me-2"><x-swatch :name="$m->name" class="me-1" />{{ $m->name }} × {{ rtrim(rtrim(number_format($m->pivot->qty_per_unit, 3), '0'), '.') }}</span>@empty — @endforelse</td>
                            <td class="t-right">
                                <div class="d-inline-flex gap-1">
                                <a href="{{ route('products.edit', $p) }}" class="btn btn-ghost btn-sm" aria-label="Edit {{ $p->name }}"><i class="fa-regular fa-pen-to-square"></i></a>
                                <form method="post" action="{{ route('products.status', $p) }}" onsubmit="return confirm('{{ $p->is_active ? 'Deactivate' : 'Reactivate' }} {{ $p->name }}?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-ghost btn-sm" aria-label="{{ $p->is_active ? 'Deactivate' : 'Reactivate' }} {{ $p->name }}" title="{{ $p->is_active ? 'Deactivate' : 'Reactivate' }}">
                                        <i class="fa-solid {{ $p->is_active ? 'fa-box-archive' : 'fa-rotate-left' }}"></i>
                                    </button>
                                </form>
                                </div>
                            </td></tr>
                    @empty
                        <tr><td colspan="6" class="empty-cell"><x-empty art="drawer" title="No products in this line yet" compact>Add standard products so sales can quote them in a click.</x-empty></td></tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
                <x-pager :paginator="$products" noun="products" />
            </section>
        </div>
    </div>
</x-app-layout>
