@push('estilos')
<style>
    .pie { background: var(--color-oscuro); color: #cdbfd8; }
    .pie a { color: #cdbfd8; text-decoration: none; }
    .pie a:hover { color: var(--color-acento); }
</style>
@endpush

<footer class="pie py-4">
    <div class="container">
        <div class="row align-items-center gy-2 text-center text-md-start">
            <div class="col-md-6">
                <strong class="text-white"><i class="bi bi-stars" style="color: var(--color-acento)"></i> Eventos Élite</strong>
                <div class="small">Organización de eventos corporativos, celebraciones y actividades sociales.</div>
            </div>
            <div class="col-md-6 text-md-end small">
                <a href="#servicios">Servicios</a> &middot;
                <a href="#paquetes">Paquetes</a> &middot;
                <a href="#contacto">Contacto</a>
                <div class="mt-1">&copy; {{ date('Y') }} Eventos Élite. Todos los derechos reservados.</div>
            </div>
        </div>
    </div>
</footer>