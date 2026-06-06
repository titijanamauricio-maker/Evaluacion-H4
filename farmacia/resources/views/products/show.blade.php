@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 700px;">
    <h2>{{ $product->name }}</h2>
    <p class="text-muted">Código: {{ $product->code }}</p>
    <ul>
        <li>Precio: Bs. {{ number_format($product->price, 2) }}</li>
        <li>Stock disponible: {{ $product->stock }}</li>
        <li>Laboratorio: {{ $product->laboratory }}</li>
    </ul>
    <a class="btn btn-secondary" href="{{ route('products.index') }}">Volver</a>
</div>
@endsection
