<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Merazcito</title>
<link rel="icon" type="image/svg+xml" href="https://cdn.simpleicons.org/laravel/FF2D20">
<style>
*{box-sizing:border-box}body{margin:0;background:#fff;color:#202532;font:15px/1.5 system-ui,-apple-system,Segoe UI,sans-serif}.site-header{border-bottom:1px solid #e9eaf0;background:#fff}.header-inner{max-width:1440px;margin:auto;min-height:76px;padding:12px 36px;display:flex;align-items:center;gap:22px}.brand{color:#202532;text-decoration:none;font-size:25px;font-weight:800;letter-spacing:-1px}.main-nav{display:flex;align-items:center;gap:5px;flex-wrap:wrap}.main-nav:first-of-type{margin-left:auto}.main-nav a{color:#626979;text-decoration:none;padding:9px 12px;border-radius:8px;font-size:14px;font-weight:600}.main-nav a:hover,.main-nav a.active{background:#f5f1ef;color:#a34e39}.account{display:flex;align-items:center;gap:12px;padding-left:18px;border-left:1px solid #e9eaf0;color:#737987;font-size:13px}.account form{margin:0}.account button{background:#fff;border:1px solid #e2e4e9;color:#515866;padding:8px 11px;font-size:13px}.container{width:calc(100% - 72px);max-width:1330px;margin:52px auto}.card-header{margin:0 0 28px;font-size:30px;letter-spacing:-.8px;line-height:1.2}.card-body{border-top:1px solid #eceef1;padding:28px 0}.toolbar{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}.btn,button{border:0;border-radius:8px;padding:10px 15px;font:inherit;font-weight:600;text-decoration:none;display:inline-block;cursor:pointer}.btn:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,.main-nav a:focus-visible{outline:3px solid #ecc1b4;outline-offset:2px}.primary{background:#252b38;color:#fff}.primary:hover{background:#454c5b}.secondary{background:#f0f1f4;color:#39404e}.edit{background:#f2f3f6;color:#353c49}.delete{background:#fff2ef;color:#aa4a3b}.btn:not(.primary):not(.secondary):not(.edit){background:#f1f2f5;color:#39404e}.tabs{display:flex;gap:20px;border-bottom:1px solid #eceef1;margin:28px 0 0}.tabs a{color:#7c8290;text-decoration:none;padding:10px 2px;border-bottom:2px solid transparent;font-weight:600}.tabs a.active{color:#a34e39;border-color:#cf765d}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;text-align:left}th,td{padding:17px 14px;border-bottom:1px solid #eff0f3}th{color:#858b97;font-size:12px;text-transform:uppercase;letter-spacing:.06em;font-weight:700}tbody tr:hover{background:#fafafa}td form{display:inline}label{display:block;font-weight:600;margin:14px 0 6px}input,select{font:inherit;color:#282e39;background:#fff;padding:10px 12px;border:1px solid #dce0e6;border-radius:8px;width:100%;max-width:500px}.search{max-width:290px}.formulario{max-width:500px}.formulario button{margin-top:20px}.notice{padding:12px 16px;background:#f4f7fb;border-radius:8px;margin:0 0 14px}.error{background:#fff1ef;color:#9d3a30}.actions{white-space:nowrap}.actions>*{margin-right:5px}.visually-hidden{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}[hidden]{display:none!important}@media(max-width:900px){.header-inner{flex-wrap:wrap;padding:14px 20px;gap:12px}.main-nav:first-of-type{order:3;margin-left:0;width:100%}.ventas-nav{margin-left:auto}.account{padding-left:10px}.container{width:calc(100% - 40px);margin:32px auto}}@media(max-width:600px){.main-nav{gap:0}.main-nav a{padding:8px}.account span{display:none}.card-header{font-size:25px}.toolbar>*{width:100%}.toolbar .btn{width:auto}.search{max-width:none}th,td{padding:12px 8px}}
</style>
</head>
<body>
<header class="site-header"><div class="header-inner">
<a class="brand" href="{{ route('productos.index') }}">Merazcito</a>
<nav class="main-nav" aria-label="Navegación principal">
<a href="{{ route('productos.index') }}" @class(['active' => request()->routeIs('productos.*')]) @if(request()->routeIs('productos.*')) aria-current="page" @endif>Productos</a>
@can('administrar')
<a href="{{ route('proveedores.index') }}" @class(['active' => request()->routeIs('proveedores.*')]) @if(request()->routeIs('proveedores.*')) aria-current="page" @endif>Proveedores</a>
<a href="{{ route('clientes.index') }}" @class(['active' => request()->routeIs('clientes.*')]) @if(request()->routeIs('clientes.*')) aria-current="page" @endif>Clientes</a>
@endcan
@can('administrar')<a href="{{ route('usuarios.index') }}" @class(['active' => request()->routeIs('usuarios.*')])>Usuarios</a>@endcan
</nav>
<nav class="main-nav ventas-nav" aria-label="Ventas"><a href="{{ route('ventas.index') }}" @class(['active' => request()->routeIs('ventas.*')]) @if(request()->routeIs('ventas.*')) aria-current="page" @endif>Ventas</a></nav>
<div class="account"><span>{{ auth()->user()->name }}</span><form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Cerrar sesión</button></form></div>
</div></header>
<main class="container">
@if(session('mensaje')) <p class="notice" role="status">{{ session('mensaje') }}</p> @endif
@if(session('error')) <p class="notice error" role="alert">{{ session('error') }}</p> @endif
@if($errors->any()) <div class="notice error" role="alert"><p>Revisa los datos del formulario:</p><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
<section class="card"><h1 class="card-header">@yield('titulo', 'Merazcito')</h1><div class="card-body">
@yield('contenido')
</div></section>
</main>
<script>
const buscador = document.getElementById('buscar');
if (buscador) {
    const filas = [...document.querySelectorAll('tr.registro')];
    buscador.addEventListener('input', () => {
        const termino = buscador.value.trim().toLocaleLowerCase('es');
        let visibles = 0;
        filas.forEach(fila => {
            const texto = [...fila.cells].filter(celda => !celda.classList.contains('actions')).map(celda => celda.textContent).join(' ');
            fila.hidden = !texto.toLocaleLowerCase('es').includes(termino);
            if (!fila.hidden) visibles++;
        });
        document.getElementById('sin-resultados').hidden = !termino || !filas.length || visibles > 0;
    });
}
</script>
</body></html>
