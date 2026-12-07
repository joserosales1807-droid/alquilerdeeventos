@push('estilos')
<style>
    .tarjeta-servicio { border: 0; border-top: 4px solid var(--color-acento); transition: transform .2s, box-shadow .2s; }
    .tarjeta-servicio:hover { transform: translateY(-6px); box-shadow: 0 10px 24px rgba(0, 0, 0, .12); }
    .icono-servicio { font-size: 2.6rem; color: var(--color-principal); }
</style>
@endpush

<section id="servicios" class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="titulo-seccion">Nuestros servicios</h2>
            <div class="linea"></div>
            <p class="text-muted mt-3">Todo lo que necesitas para que tu evento salga perfecto.</p>
        </div>

        <div class="row g-4">
            <div class="col-sm-6 col-lg-4">
                <div class="card tarjeta-servicio h-100 text-center shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-briefcase icono-servicio"></i>
                        <h5 class="card-title mt-3">Eventos corporativos</h5>
                        <p class="card-text text-muted">Conferencias, lanzamientos, capacitaciones y reuniones empresariales.</p>
                    </div>
                </div>  
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card tarjeta-servicio h-100 text-center shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-balloon-heart icono-servicio"></i>
                        <h5 class="card-title mt-3">Celebraciones</h5>
                        <p class="card-text text-muted">Bodas, cumpleaños, quinceañeras y fiestas a tu medida.</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card tarjeta-servicio h-100 text-center shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-flower1 icono-servicio"></i>
                        <h5 class="card-title mt-3">Decoración</h5>
                        <p class="card-text text-muted">Ambientación y diseño de espacios acorde al estilo de tu evento.</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card tarjeta-servicio h-100 text-center shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-badge-4k icono-servicio"></i>
                        <h5 class="card-title mt-3">Montaje de escenarios</h5>
                        <p class="card-text text-muted">Tarimas, pantallas y estructuras seguras para presentaciones y shows.</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card tarjeta-servicio h-100 text-center shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-lightbulb icono-servicio"></i>
                        <h5 class="card-title mt-3">Iluminación y sonido</h5>
                        <p class="card-text text-muted">Equipos profesionales de luces y audio para crear el ambiente ideal.</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card tarjeta-servicio h-100 text-center shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-calendar-check icono-servicio"></i>
                        <h5 class="card-title mt-3">Coordinación de actividades</h5>
                        <p class="card-text text-muted">Un equipo que supervisa cada detalle el día de tu evento.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>