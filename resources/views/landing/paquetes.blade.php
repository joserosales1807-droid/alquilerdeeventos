@push('estilos')
<style>
    .paquete { border: 2px solid transparent; }
    .paquete.destacado { border-color: var(--color-acento); }
    .paquete .precio { color: var(--color-principal); font-size: 2rem; font-weight: 700; }
</style>
@endpush

<section id="paquetes" class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="titulo-seccion">Paquetes de eventos</h2>
            <div class="linea"></div>
            <p class="text-muted mt-3">Combinamos varios servicios en paquetes pensados para cada ocasión.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card paquete h-100 shadow-sm text-center">
                    <div class="card-body p-4">
                        <h4 class="card-title">Corporativo básico</h4>
                        <p class="precio my-3">L. 15,000</p>
                        <ul class="list-unstyled text-muted text-start">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Coordinación del evento</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Sonido básico</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Mobiliario para 50 personas</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Duración: 4 horas</li>
                        </ul>
                        <a href="#contacto" class="btn btn-outline-secondary w-100 mt-2">Consultar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card paquete destacado h-100 shadow text-center">
                    <div class="card-body p-4">
                        <span class="badge text-bg-warning mb-2">Más solicitado</span>
                        <h4 class="card-title">Celebración premium</h4>
                        <p class="precio my-3">L. 35,000</p>
                        <ul class="list-unstyled text-muted text-start">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Decoración completa</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Iluminación y sonido</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Mobiliario para 100 personas</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Duración: 6 horas</li>
                        </ul>
                        <a href="#contacto" class="btn btn-acento w-100 mt-2">Solicitar información</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card paquete h-100 shadow-sm text-center">
                    <div class="card-body p-4">
                        <h4 class="card-title">Empresarial completo</h4>
                        <p class="precio my-3">L. 60,000</p>
                        <ul class="list-unstyled text-muted text-start">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Escenario y tarima</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Proyección, luces y sonido</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Mobiliario para 250 personas</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Duración: 10 horas</li>
                        </ul>
                        <a href="#contacto" class="btn btn-outline-secondary w-100 mt-2">Consultar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>