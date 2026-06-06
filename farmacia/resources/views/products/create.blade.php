@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 700px;">
    <h2>Crear producto</h2>
    <form method="POST" action="{{ route('products.store') }}">
        @csrf
        <div class="form-grid">
            <div>
                <label for="code">Código</label>
                <input id="code" name="code" value="{{ old('code') }}" required>
            </div>
            <div>
                <label for="name">Nombre</label>
                <input id="name" name="name" value="{{ old('name') }}" required>
            </div>
            <div>
                <label for="price">Precio</label>
                <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price') }}" required>
            </div>
            <div>
                <label for="stock">Stock</label>
                <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', 0) }}" required>
            </div>
            <div>
                <label for="laboratory">Laboratorio</label>
                <input id="laboratory" name="laboratory" value="{{ old('laboratory') }}" required>
            </div>
        </div>
        <div style="margin-top: 16px;">
            <button class="btn btn-primary" type="submit">Guardar</button>
            <a class="btn btn-secondary" href="{{ route('products.index') }}">Cancelar</a>
        </div>
    </form>
</div>
@endsection
