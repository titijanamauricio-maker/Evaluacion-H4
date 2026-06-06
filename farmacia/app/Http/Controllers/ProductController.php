<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:productos,codigo'],
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'laboratory' => ['required', 'string', 'max:100'],
        ]);

        $product = Product::create(Product::mapFormData($data));

        DB::table('stock')->updateOrInsert(
            ['producto_id' => $product->id, 'sucursal_id' => 1],
            ['cantidad' => (int) $data['stock'], 'stock_minimo' => 0, 'stock_maximo' => 1000]
        );

        return redirect()->route('products.index')->with('success', 'Producto creado con éxito.');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:productos,codigo,' . $product->id],
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'laboratory' => ['required', 'string', 'max:100'],
        ]);

        $product->update(Product::mapFormData($data, $product->laboratorio_id));

        DB::table('stock')->updateOrInsert(
            ['producto_id' => $product->id, 'sucursal_id' => 1],
            ['cantidad' => (int) $data['stock'], 'stock_minimo' => 0, 'stock_maximo' => 1000]
        );

        return redirect()->route('products.index')->with('success', 'Producto actualizado.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Producto eliminado.');
    }
}
