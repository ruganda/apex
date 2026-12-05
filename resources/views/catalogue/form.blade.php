@php $bom = old('bom', $product->materials->map(fn ($m) => ['material_id' => $m->id, 'qty' => $m->pivot->qty_per_unit])->values()->all()); $bom = array_pad($bom, max(count($bom) + 2, 4), ['material_id' => null, 'qty' => null]); @endphp
<x-app-layout :title="$product->exists ? $product->name : 'Add product'" :crumbs="[['Product lines', route('catalogue.index')], $product->exists ? $product->name : 'Add product']">
    <form method="post" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
        @csrf @if ($product->exists) @method('put') @endif
        <x-page-head :title="$product->exists ? $product->name : 'Add product'">
            <x-slot:actions><a href="{{ route('catalogue.index') }}" class="btn btn-ghost">Cancel</a><button class="btn btn-primary">Save product</button></x-slot:actions>
        </x-page-head>
        <div class="row"><div class="col-xl-9">
            <div class="field-section">
                <div class="about"><h3>Product</h3><p>Shown to sales when building an order.</p></div>
                <div class="row g-3">
                    <div class="col-md-6"><x-input-label for="name" value="Name" /><x-text-input id="name" name="name" :value="old('name', $product->name)" required /><x-input-error :messages="$errors->get('name')" /></div>
                    <div class="col-md-3"><x-input-label for="code" value="Code" /><x-text-input id="code" name="code" :value="old('code', $product->code)" required /><x-input-error :messages="$errors->get('code')" /></div>
                    <div class="col-md-3"><x-input-label for="cat" value="Product line" /><select class="form-select" id="cat" name="product_category_id">@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('product_category_id', $product->product_category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
                    <div class="col-12"><x-input-label for="desc" value="Description" /><x-text-input id="desc" name="description" :value="old('description', $product->description)" /></div>
                    <div class="col-md-4"><x-input-label for="price" value="Base price, UGX" /><x-text-input id="price" name="base_price" class="num" :value="old('base_price', $product->base_price)" required /><x-input-error :messages="$errors->get('base_price')" /></div>
                    <div class="col-md-4"><x-input-label for="hours" value="Bench hours per unit" /><x-text-input id="hours" name="bench_hours" class="num" :value="old('bench_hours', $product->bench_hours)" required /><x-input-error :messages="$errors->get('bench_hours')" /></div>
                    <div class="col-md-4 d-flex align-items-end"><div class="form-check mb-2"><input type="hidden" name="is_active" value="0"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="active" @checked(old('is_active', $product->is_active))><label class="form-check-label" for="active">Available for new orders</label></div></div>
                </div>
            </div>
            <div class="field-section">
                <div class="about"><h3>Bill of materials</h3><p>Quantity of each material per unit. Used to check and reserve stock when orders are booked.</p></div>
                <div class="panel">
                    <table class="table">
                        <thead><tr><th>Material</th><th class="t-right" style="width:160px">Qty per unit</th></tr></thead>
                        <tbody>
                        @foreach ($bom as $i => $row)
                            <tr><td><select class="form-select form-select-sm" name="bom[{{ $i }}][material_id]" aria-label="Material"><option value="">—</option>@foreach ($materials as $m)<option value="{{ $m->id }}" @selected(($row['material_id'] ?? null) == $m->id)>{{ $m->name }} ({{ $m->unit }})</option>@endforeach</select></td>
                                <td><input class="form-control form-control-sm text-end num" name="bom[{{ $i }}][qty]" value="{{ $row['qty'] ?? '' }}" aria-label="Quantity"></td></tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <x-input-error :messages="$errors->get('bom.*')" />
            </div>
        </div></div>
    </form>
</x-app-layout>
