@extends('layouts.app')

@section('content')
<div class="grid">
    <div class="card">
        <span class="chip info">Ventas hoy</span>
        <h2 style="font-size: 32px; margin: 10px 0 0;">Bs. {{ number_format($salesToday, 2) }}</h2>
        <p class="text-muted">Total acumulado del día.</p>
    </div>
    <div class="card">
        <span class="chip warning">Stock bajo</span>
        <h2 style="font-size: 32px; margin: 10px 0 0;">{{ $lowStockProducts->count() }}</h2>
        <p class="text-muted">Productos con menos de 5 unidades.</p>
    </div>
    <div class="card">
        <span class="chip success">Rol</span>
        <h2 style="font-size: 24px; margin: 10px 0 0;">{{ auth()->user()->role === 'admin' ? 'Administrador' : 'Vendedor' }}</h2>
        <p class="text-muted">{{ auth()->user()->name }}</p>
    </div>
</div>

<div class="card">
    <h3>Productos con stock bajo</h3>
    @if($lowStockProducts->isEmpty())
        <p class="text-muted">No hay productos con stock bajo en este momento.</p>
    @else
        <table>
            <thead>
                <tr><th>Código</th><th>Producto</th><th>Stock</th><th>Laboratorio</th></tr>
            </thead>
            <tbody>
                @foreach($lowStockProducts as $product)
                    <tr>
                        <td>{{ $product->code }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ $product->laboratory }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="card">
    <h3>Acciones rápidas</h3>
    <div class="grid">
        <a class="btn btn-primary" href="{{ route('sales.create') }}">Registrar venta</a>
        @if(auth()->user()->isAdmin())
            <a class="btn btn-secondary" href="{{ route('products.index') }}">Gestionar productos</a>
        @endif
    </div>
</div>
@endsection
