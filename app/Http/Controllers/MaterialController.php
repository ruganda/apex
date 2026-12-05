<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $q = Material::query()->withCount(['reservations as open_reservations' => fn ($r) => $r->whereNull('consumed_at')]);
        if ($term = $request->string('q')->trim()->toString()) {
            $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('sku', 'like', "%{$term}%"));
        }
        $materials = $q->orderBy('name')->get();
        if ($request->query('filter') === 'low') {
            $materials = $materials->filter->isLow()->values();
        }

        return view('materials.index', [
            'materials' => $materials,
            'lowCount' => Material::all()->filter->isLow()->count(),
            'canManage' => $request->user()->can('materials.manage'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:32', 'unique:materials,sku'],
            'name' => ['required', 'string', 'max:120'],
            'unit' => ['required', 'string', 'max:16'],
            'stock_qty' => ['required', 'numeric', 'min:0'],
            'reorder_level' => ['required', 'numeric', 'min:0'],
            'unit_cost' => ['nullable', 'integer', 'min:0'],
        ]);
        Material::create($data);

        return back()->with('status', "{$data['name']} added.");
    }

    /** Goods received (+) or written off (−). */
    public function adjust(Request $request, Material $material)
    {
        $data = $request->validate([
            'change' => ['required', 'numeric', 'not_in:0', 'min:-'.$material->freeQty()],
            'reorder_level' => ['nullable', 'numeric', 'min:0'],
        ], ['change.min' => 'You cannot write off stock that is reserved for orders.']);
        $material->stock_qty = $material->stock_qty + $data['change'];
        if (isset($data['reorder_level'])) {
            $material->reorder_level = $data['reorder_level'];
        }
        $material->save();

        return back()->with('status', "{$material->name}: stock now ".rtrim(rtrim(number_format($material->stock_qty, 2), '0'), '.')." {$material->unit}.");
    }

    /** Renames and re-specs a material (SKU, unit, cost) — stock levels are changed via adjust() instead. */
    public function update(Request $request, Material $material)
    {
        $material->update($request->validate([
            'sku' => ['required', 'string', 'max:32', Rule::unique('materials', 'sku')->ignore($material)],
            'name' => ['required', 'string', 'max:120'],
            'unit' => ['required', 'string', 'max:16'],
            'unit_cost' => ['nullable', 'integer', 'min:0'],
        ]));

        return back()->with('status', "{$material->name} updated.");
    }

    public function destroy(Material $material)
    {
        if ($material->products()->exists() || $material->reservations()->exists()) {
            return back()->withErrors(['material' => "{$material->name} is used in a product's bill of materials or has reservation history, so it can't be deleted."]);
        }

        $material->delete();

        return redirect()->route('materials.index')->with('status', "{$material->name} deleted.");
    }
}
