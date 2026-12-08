<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Panel') | Eventos Élite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --color-principal: #4a1d6b; --color-oscuro: #2a0f3d; --color-acento: #e0a526; }
        body { background: #f4f1f7; }
        .sidebar, .offcanvas { background: var(--color-oscuro); }
        .sidebar { width: 260px; min-height: 100vh; flex-shrink: 0; }
        .brand { color: #fff; font-weight: 700; padding: 18px 20px; display: block; text-decoration: none; }
        .brand .bi { color: var(--color-acento); }
        .nav-link { color: #cdbfd8; padding: 10px 20px; border-left: 4px solid transparent; }
        .nav-link:hover { color: #fff; background: rgba(255, 255, 255, .06); }
        .nav-link.active { color: #fff; border-left-color: var(--color-acento); background: rgba(255, 255, 255, .1); }
        .topbar { background: #fff; box-shadow: 0 1px 4px rgba(0, 0, 0, .08); }
        .btn-acento { background: var(--color-acento); color: #2a0f3d; font-weight: 600; border: 0; }
        .btn-acento:hover { background: #c78f17; color: #fff; }
        main { min-width: 0; }
    </style>
    @stack('estilos')
</head>
<body>
<div class="d-flex">

    <aside class="sidebar d-none d-lg-block">
        <a href="{{ url('/dashboard') }}" class="brand"><i class="bi bi-stars me-1"></i> Eventos Élite</a>
        @include('layouts.menu')
    </aside>

    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="menuMovil" style="width: 260px;">
        <div class="offcanvas-header">
            <a href="{{ url('/dashboard') }}" class="brand p-0"><i class="bi bi-stars me-1"></i> Eventos Élite</a>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">@include('layouts.menu')</div>
    </div>

    <div class="flex-grow-1" style="min-width: 0;">
        <header class="topbar d-flex justify-content-between align-items-center px-3 px-lg-4 py-3">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#menuMovil" aria-label="Abrir menú"><i class="bi bi-list"></i></button>
                <h5 class="mb-0">@yield('titulo', 'Panel')</h5>
            </div>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <span class="d-none d-sm-inline"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
                <span class="badge text-bg-secondary">{{ ucfirst(auth()->user()->rol) }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-box-arrow-right"></i> <span class="d-none d-md-inline">Cerrar sesión</span></button>
                </form>
            </div>
        </header>

        <main class="p-3 p-lg-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('contenido')
        </main>
    </div>
</div>

<div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formEliminar" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Confirmar eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                ¿Seguro que deseas eliminar <strong id="nombreEliminar"></strong>? Esta acción no se puede deshacer.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger">Eliminar</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('modalEliminar').addEventListener('show.bs.modal', function (evento) {
        var boton = evento.relatedTarget;
        document.getElementById('formEliminar').action = boton.dataset.action;
        document.getElementById('nombreEliminar').textContent = boton.dataset.nombre;
    });
</script>
@stack('scripts')
</body>
</html>