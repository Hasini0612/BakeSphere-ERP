<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with('supplier')->latest()->paginate(12);
        return view('products.index', compact('products'));
    }
    public function create(): View
    {
        return view('products.form', ['product' => new Product(), 'suppliers' => Supplier::orderBy('name')->get()]);
    }
    public function store(Request $request): RedirectResponse
    {
        Product::create($this->validated($request));
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }
    public function edit(Product $product): View
    {
        return view('products.form', ['product' => $product, 'suppliers' => Supplier::orderBy('name')->get()]);
    }
    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validated($request));
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return back()->with('success', 'Product removed.');
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'supplier_id' => ['nullable','exists:suppliers,id'],
            'name' => ['required','string','max:120'],
            'sku' => ['required','string','max:60'],
            'category' => ['required','string','max:80'],
            'description' => ['nullable','string','max:500'],
            'price' => ['required','numeric','min:0'],
            'cost' => ['required','numeric','min:0'],
            'stock' => ['required','integer','min:0'],
            'reorder_level' => ['required','integer','min:0'],
            'is_active' => ['nullable','boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
