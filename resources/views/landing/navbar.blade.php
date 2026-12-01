@push('estilos')
<style>
    .navbar { background: var(--color-oscuro); }
    .navbar-brand .bi { color: var(--color-acento); }
    .nav-link:hover { color: var(--color-acento) !important; }
</style>
@endpush

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#inicio">
            <i class="bi bi-stars me-1"></i> Eventos <span style="color: var(--color-acento)">Élite</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
                <li class="nav-item"><a class="nav-link" href="#paquetes">Paquetes</a></li>
                <li class="nav-item"><a class="nav-link" href="#galeria">Galería</a></li>
                <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>

                @auth
                    <li class="nav-item">
                        <a class="btn btn-acento btn-sm ms-lg-2" href="{{ url('/dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Panel
                        </a>
                    </li>
                @else
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="btn btn-outline-acento btn-sm ms-lg-2" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Acceso empleados
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>