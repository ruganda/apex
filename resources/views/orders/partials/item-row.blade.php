<tr data-row>
    <td>
        <select class="form-select form-select-sm" name="items[{{ $i }}][product_id]" data-product aria-label="Product">
            <option value="">Custom item…</option>
            @foreach ($products->groupBy('category.name') as $cat => $group)
                <optgroup label="{{ $cat }}">
                    @foreach ($group as $p)<option value="{{ $p->id }}" @selected(($item['product_id'] ?? null) == $p->id)>{{ $p->name }} · {{ $p->code }}</option>@endforeach
                </optgroup>
            @endforeach
        </select>
        <input class="form-control form-control-sm mt-1 {{ ($item['product_id'] ?? null) ? 'd-none' : '' }}" name="items[{{ $i }}][description]" value="{{ ($item['product_id'] ?? null) ? '' : ($item['description'] ?? '') }}" placeholder="Describe the custom item" data-desc>
        <div class="text-muted small-2 mt-1" data-hint></div>
    </td>
    <td><input class="form-control form-control-sm text-end num" name="items[{{ $i }}][qty]" value="{{ $item['qty'] ?? 1 }}" inputmode="numeric" data-qty aria-label="Quantity"></td>
    <td><input class="form-control form-control-sm text-end num" name="items[{{ $i }}][unit_price]" value="{{ $item['unit_price'] ?? '' }}" inputmode="numeric" data-price aria-label="Unit price"></td>
    <td><input class="form-control form-control-sm text-end num" name="items[{{ $i }}][bench_hours]" value="{{ $item['bench_hours'] ?? '' }}" inputmode="decimal" data-hours aria-label="Bench hours each" placeholder="—"></td>
    <td class="t-right num" data-total>—</td>
    <td class="t-right"><button type="button" class="btn btn-ghost btn-sm" data-remove aria-label="Remove item"><i class="fa-solid fa-xmark"></i></button></td>
</tr>
