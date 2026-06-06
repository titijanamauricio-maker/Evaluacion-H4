<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FARMABOL</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fb; color: #17324d; margin: 0; }
        .nav { background: #12395d; color: white; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .nav a { color: white; text-decoration: none; margin-left: 14px; font-weight: 600; }
        .container { max-width: 1100px; margin: 0 auto; padding: 24px; }
        .card { background: white; border-radius: 12px; padding: 18px; box-shadow: 0 6px 18px rgba(17, 41, 70, .08); margin-bottom: 18px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; }
        .chip { padding: 8px 10px; border-radius: 999px; display: inline-block; font-size: 13px; font-weight: 700; }
        .chip.success { background: #e8fff4; color: #147d3b; }
        .chip.warning { background: #fff6e8; color: #b77100; }
        .chip.info { background: #edf4ff; color: #2a5bb5; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #e5ebf2; text-align: left; }
        th { background: #eff5fc; }
        .btn { display: inline-block; padding: 10px 14px; border-radius: 8px; text-decoration: none; font-weight: 700; border: 0; cursor: pointer; }
        .btn-primary { background: #1e6bb8; color: white; }
        .btn-secondary { background: #e7eef7; color: #12395d; }
        .btn-danger { background: #b42318; color: white; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
        label { display: block; margin-bottom: 6px; font-weight: 700; font-size: 14px; }
        input, select { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #ccd9ea; border-radius: 8px; font-size: 14px; }
        .text-muted { color: #58708f; font-size: 13px; }
    </style>
</head>
<body>
    <nav class="nav">
        <strong>FARMABOL · Sistema de Inventarios y Ventas</strong>
        <div>
            @auth
                <a href="{{ route('dashboard') }}">Inicio</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('products.index') }}">Productos</a>
                @endif
                <a href="{{ route('sales.create') }}">Registrar Venta</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline; margin-left:12px;">
                    @csrf
                    <button class="btn btn-secondary" type="submit">Salir</button>
                </form>
            @endauth
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="card"><span class="chip success">{{ session('success') }}</span></div>
        @endif

        @if($errors->any())
            <div class="card">
                <strong>Atención:</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
