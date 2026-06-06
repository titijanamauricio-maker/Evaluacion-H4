@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 700px;">
    <h2>Editar producto</h2>
    <form method="POST" action="{{ route('products.update', $product) }}">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div>
                <label for="code">Código</label>
                <input id="code" name="code" value="{{ old('code', $product->code) }}" required>
            </div>
            <div>
                <label for="name">Nombre</label>
                <input id="name" name="name" value="{{ old('name', $product->name) }}" required>
            </div>
            <div>
                <label for="price">Precio</label>
                <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
            </div>
            <div>
                <label for="stock">Stock</label>
                <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $product->stock) }}" required>
            </div>
            <div>
                <label for="laboratory">Laboratorio</label>
                <input id="laboratory" name="laboratory" value="{{ old('laboratory', $product->laboratory) }}" required>
            </div>
        </div>
        <div style="margin-top: 16px;">
            <button class="btn btn-primary" type="submit">Actualizar</button>
            <a class="btn btn-secondary" href="{{ route('products.index') }}">Cancelar</a>
        </div>
    </form>
</div>
@endsection
