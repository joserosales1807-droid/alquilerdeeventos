@push('estilos')
<style>
    .hero {
        min-height: 88vh;
        display: flex; align-items: center;
        color: #fff;
        background:
            linear-gradient(rgba(42, 15, 61, .78), rgba(42, 15, 61, .78)),
            url('https://picsum.photos/seed/evento-principal/1600/900') center / cover no-repeat;
    }
    .hero h1 { font-weight: 700; }
</style>
@endpush

<header class="hero" id="inicio">
    <div class="container text-center text-lg-start">
        <div class="row">
            <div class="col-lg-8">
                <p class="text-uppercase fw-semibold mb-2" style="color: var(--color-acento); letter-spacing: 2px;">
                    Organización de eventos
                </p>
                <h1 class="display-4 mb-3">Hacemos de tu evento una experiencia inolvidable</h1>
                <p class="lead mb-4">
                    Eventos corporativos, celebraciones y actividades sociales. Nos encargamos de la
                    organización, la decoración, el montaje y los equipos para que tú solo disfrutes.
                </p>
                <a href="#contacto" class="btn btn-acento btn-lg me-2 mb-2">
                    <i class="bi bi-chat-dots"></i> Solicitar información
                </a>
                <a href="#servicios" class="btn btn-outline-light btn-lg mb-2">Ver servicios</a>
            </div>
        </div>
    </div>
</header>