<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = ProductCategory::withCount('products')->orderBy('name')->get();
        $products = Product::with(['category', 'materials'])
            ->when($request->filled('category'), fn ($q) => $q->where('product_category_id', $request->integer('category')))
            ->when($request->string('q')->trim()->toString(), fn ($q, $t) => $q->where(fn ($w) => $w->where('name', 'like', "%{$t}%")->orWhere('code', 'like', "%{$t}%")))
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('catalogue.index', compact('categories', 'products'));
    }

    public function create()
    {
        return view('catalogue.form', $this->formData(new Product(['is_active' => true])));
    }

    public function store(Request $request)
    {
        $product = Product::create($this->validated($request));
        $product->materials()->sync($this->bom($request));

        return redirect()->route('catalogue.index')->with('status', "{$product->name} added.");
    }

    public function edit(Product $product)
    {
        return view('catalogue.form', $this->formData($product->load('materials')));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));
        $product->materials()->sync($this->bom($request));

        return redirect()->route('catalogue.index')->with('status', "{$product->name} updated.");
    }

    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('status', $product->name.($product->is_active ? ' reactivated.' : ' deactivated.'));
    }

    private function formData(Product $product): array
    {
        return ['product' => $product, 'categories' => ProductCategory::orderBy('name')->get(), 'materials' => Material::orderBy('name')->get()];
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'code' => ['required', 'string', 'max:24', Rule::unique('products', 'code')->ignore($product)],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
            'base_price' => ['required', 'integer', 'min:0'],
            'bench_hours' => ['required', 'numeric', 'min:0', 'max:500'],
            'is_active' => ['boolean'],
            'bom' => ['array'],
            'bom.*.material_id' => ['nullable', 'exists:materials,id', 'distinct'],
            'bom.*.qty' => ['nullable', 'numeric', 'min:0'],
        ]);
        unset($data['bom']);

        return $data + ['is_active' => $request->boolean('is_active')];
    }

    private function bom(Request $request): array
    {
        return collect($request->input('bom', []))
            ->filter(fn ($r) => ! empty($r['material_id']) && (float) ($r['qty'] ?? 0) > 0)
            ->mapWithKeys(fn ($r) => [(int) $r['material_id'] => ['qty_per_unit' => (float) $r['qty']]])
            ->all();
    }
}
