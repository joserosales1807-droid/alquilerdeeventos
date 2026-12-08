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
            <p class="text-muted mt-3">Combinamos varios servicios en paquetes pensados para cada ocasión. Toca un paquete para ver el detalle.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 justify-content-center">
            @forelse ($paquetes as $paquete)
                <div class="col">
                    <div class="card paquete {{ $loop->index === 1 ? 'destacado shadow' : 'shadow-sm' }} h-100 text-center">
                        <div class="card-body p-4 d-flex flex-column">
                            @if ($loop->index === 1)
                                <div><span class="badge text-bg-warning mb-2">Más solicitado</span></div>
                            @endif
                            <h4 class="card-title">{{ $paquete->nombre }}</h4>
                            <p class="precio my-3">L. {{ number_format($paquete->precio, 0) }}</p>
                            <ul class="list-unstyled text-muted text-start">
                                @foreach ($paquete->servicios as $servicio)
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>{{ $servicio->nombre }}</li>
                                @endforeach
                                <li class="mb-2"><i class="bi bi-clock-fill text-success me-2"></i>Duración: {{ $paquete->duracion }} horas</li>
                                <li class="mb-2"><i class="bi bi-people-fill text-success me-2"></i>Hasta {{ $paquete->capacidad_personas }} personas</li>
                            </ul>
                            <button type="button" class="btn {{ $loop->index === 1 ? 'btn-acento' : 'btn-outline-secondary' }} w-100 mt-auto stretched-link"
                                    data-bs-toggle="modal" data-bs-target="#modalDetalle" data-clave="p-{{ $paquete->id }}">
                                <i class="bi bi-eye"></i> Ver detalle y reservar
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">Pronto publicaremos nuestros paquetes.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- Ventana de detalle compartida por servicios y paquetes --}}
@include('landing.detalle')