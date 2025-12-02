<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('stockMovements')->orderBy('name')->get();

        $movements = StockMovement::with('product', 'user')
            ->orderBy('created_at', 'desc')
            ->limit(200)
            ->get();

        return view('inventory.reports.index', compact('products', 'movements'));
    }
}
