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
        .sidebar { width: 250px; min-height: 100vh; background: var(--color-oscuro); }
        .sidebar .brand { color: #fff; font-weight: 700; padding: 18px 20px; display: block; text-decoration: none; }
        .sidebar .brand .bi { color: var(--color-acento); }
        .sidebar .nav-link { color: #cdbfd8; padding: 10px 20px; border-left: 4px solid transparent; }
        .sidebar .nav-link:hover { color: #fff; background: rgba(255, 255, 255, .06); }
        .sidebar .nav-link.active { color: #fff; border-left-color: var(--color-acento); background: rgba(255, 255, 255, .1); }
        .topbar { background: #fff; box-shadow: 0 1px 4px rgba(0, 0, 0, .08); }
        .btn-acento { background: var(--color-acento); color: #2a0f3d; font-weight: 600; border: 0; }
        .btn-acento:hover { background: #c78f17; color: #fff; }
    </style>
    @stack('estilos')
</head>
<body>
<div class="d-flex">

    <aside class="sidebar d-none d-lg-block">
        <a href="{{ url('/dashboard') }}" class="brand"><i class="bi bi-stars me-1"></i> Eventos Élite</a>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a class="nav-link" href="{{ url('/') }}">
                <i class="bi bi-globe me-2"></i>Ver sitio público
            </a>
        </nav>
    </aside>

    <div class="flex-grow-1">
        <header class="topbar d-flex justify-content-between align-items-center px-4 py-3">
            <h5 class="mb-0">@yield('titulo', 'Panel')</h5>
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </header>

        <main class="p-4">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>