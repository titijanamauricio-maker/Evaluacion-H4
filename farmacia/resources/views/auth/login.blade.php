@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 420px; margin: 40px auto;">
    <h2>Acceso FARMABOL</h2>
    <p class="text-muted">Ingrese sus credenciales para continuar.</p>

    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <div style="margin-bottom: 12px;">
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div style="margin-bottom: 12px;">
            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" required>
        </div>
        <div style="margin-bottom: 12px;">
            <label><input type="checkbox" name="remember"> Recordarme</label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Ingresar</button>
    </form>
</div>
@endsection
