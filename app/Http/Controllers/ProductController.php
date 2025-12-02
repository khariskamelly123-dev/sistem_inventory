<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['stockMovements' => function($q) {
            $q->latest()->limit(1);
        }])->orderBy('sku')->get();
        return view('inventory.products.index', compact('products'));
    }

    public function create()
    {
        $user = auth()->user();
        if (! $user || $user->role !== 'warehouse') {
            abort(403, 'Akses gudang diperlukan.');
        }
        return view('inventory.products.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if (! $user || $user->role !== 'warehouse') {
            abort(403, 'Akses gudang diperlukan.');
        }
        $data = $request->validate([
            'sku' => 'nullable|string|unique:products,sku',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        Product::create($data);

        return redirect()->route('products.index')->with('success', __('messages.product_created'));
    }

    public function edit(Product $product)
    {
        $user = auth()->user();
        if (! $user || $user->role !== 'warehouse') {
            abort(403, 'Akses gudang diperlukan.');
        }
        return view('inventory.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $user = auth()->user();
        if (! $user || $user->role !== 'warehouse') {
            abort(403, 'Akses gudang diperlukan.');
        }
        $data = $request->validate([
            'sku' => "nullable|string|unique:products,sku,{$product->id}",
            'name' => 'required|string',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $product->update($data);

        return redirect()->route('products.index')->with('success', __('messages.product_updated'));
    }

    public function destroy(Product $product)
    {
        $user = auth()->user();
        if (! $user || $user->role !== 'warehouse') {
            abort(403, 'Warehouse access required.');
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', __('messages.product_deleted'));
    }
}
