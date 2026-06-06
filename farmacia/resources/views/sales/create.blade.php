@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 620px;">
    <h2>Registrar venta</h2>
    <p class="text-muted">Seleccione un producto, indique la cantidad y el sistema descontará el stock automáticamente.</p>

    <form method="POST" action="{{ route('sales.store') }}">
        @csrf
        <div style="margin-bottom: 12px;">
            <label for="product_id">Producto</label>
            <select id="product_id" name="product_id" required>
                <option value="">Seleccione un producto</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }} · Stock: {{ $product->stock }} · Bs. {{ number_format($product->price, 2) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom: 12px;">
            <label for="quantity">Cantidad</label>
            <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required>
        </div>
        <div>
            <button class="btn btn-primary" type="submit">Registrar venta</button>
            <a class="btn btn-secondary" href="{{ route('dashboard') }}">Volver</a>
        </div>
    </form>
</div>
@endsection
