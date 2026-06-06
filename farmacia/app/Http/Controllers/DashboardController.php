<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $lowStockProducts = Product::all()
            ->filter(fn (Product $product) => $product->stock < 5)
            ->sortBy('stock');

        $salesToday = Sale::whereDate('created_at', today())->sum('total');

        return view('dashboard', compact('lowStockProducts', 'salesToday'));
    }
}
