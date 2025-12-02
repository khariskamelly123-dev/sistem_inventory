<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function createIn(Product $product)
    {
        $user = auth()->user();
        if (! $user || $user->role !== 'warehouse') {
            abort(403, __('messages.warehouse_access_required'));
        }
        return view('inventory.stock.in', compact('product'));
    }

    public function storeIn(Request $request, Product $product)
    {
        $user = auth()->user();
        if (! $user || $user->role !== 'warehouse') {
            abort(403, __('messages.warehouse_access_required'));
        }
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
            'reference' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        $q = intval($data['quantity']);

        $product->increment('quantity', $q);

        StockMovement::create([
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => $q,
            'reference' => $data['reference'] ?? null,
            'note' => $data['note'] ?? null,
            'user_id' => Auth::id(),
        ]);
        return redirect()->route('products.index')->with('success', __('messages.stock_increased', ['q' => $q, 'name' => $product->name]));
    }

    public function createOut(Product $product)
    {
        $user = auth()->user();
        if (! $user || $user->role !== 'warehouse') {
            abort(403, __('messages.warehouse_access_required'));
        }
        return view('inventory.stock.out', compact('product'));
    }

    public function storeOut(Request $request, Product $product)
    {
        $user = auth()->user();
        if (! $user || $user->role !== 'warehouse') {
            abort(403, __('messages.warehouse_access_required'));
        }
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
            'reference' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        $q = intval($data['quantity']);

        if ($product->quantity < $q) {
            return back()->withErrors(['quantity' => __('messages.not_enough_stock')])->with('error', __('messages.not_enough_stock'));
        }

        $product->decrement('quantity', $q);

        StockMovement::create([
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => $q,
            'reference' => $data['reference'] ?? null,
            'note' => $data['note'] ?? null,
            'user_id' => Auth::id(),
        ]);
        return redirect()->route('products.index')->with('success', __('messages.stock_decreased', ['q' => $q, 'name' => $product->name]));
    }
}
