<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductCategoryController extends Controller
{
    public function store(Request $request)
    {
        ProductCategory::create($request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:product_categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]));

        return back()->with('status', 'Product line added.');
    }

    public function update(Request $request, ProductCategory $category)
    {
        $category->update($request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('product_categories', 'name')->ignore($category)],
            'description' => ['nullable', 'string', 'max:255'],
        ]));

        return back()->with('status', 'Product line updated.');
    }

    public function destroy(ProductCategory $category)
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['category' => "{$category->name} still has products in it — move or remove those first."]);
        }

        $category->delete();

        return redirect()->route('catalogue.index')->with('status', "{$category->name} deleted.");
    }
}
