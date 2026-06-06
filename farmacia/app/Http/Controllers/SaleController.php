<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function create()
    {
        $products = Product::all()->filter(fn (Product $product) => $product->stock > 0);

        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:productos,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($product->stock < $data['quantity']) {
            return back()->withErrors(['quantity' => 'Stock insuficiente para esta venta.'])->withInput();
        }

        $total = $product->price * $data['quantity'];

        $stockRecord = DB::table('stock')
            ->where('producto_id', $product->id)
            ->where('sucursal_id', 1)
            ->first();

        if (! $stockRecord || $stockRecord->cantidad < $data['quantity']) {
            return back()->withErrors(['quantity' => 'Stock insuficiente para esta venta.'])->withInput();
        }

        DB::table('stock')
            ->where('producto_id', $product->id)
            ->where('sucursal_id', 1)
            ->decrement('cantidad', $data['quantity']);

        Sale::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'quantity' => $data['quantity'],
            'total' => $total,
        ]);

        return redirect()->route('dashboard')->with('success', 'Venta registrada correctamente.');
    }
}
