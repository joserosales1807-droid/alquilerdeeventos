@push('estilos')
<style>
    .tarjeta-servicio { border: 0; border-top: 4px solid var(--color-acento); transition: transform .2s, box-shadow .2s; }
    .tarjeta-servicio:hover { transform: translateY(-6px); box-shadow: 0 10px 24px rgba(0, 0, 0, .12); }
    .icono-servicio { font-size: 2.6rem; color: var(--color-principal); }
</style>
@endpush

@php
    $iconos = ['bi-briefcase', 'bi-balloon-heart', 'bi-flower1', 'bi-badge-4k', 'bi-lightbulb', 'bi-calendar-check'];
@endphp

<section id="servicios" class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="titulo-seccion">Nuestros servicios</h2>
            <div class="linea"></div>
            <p class="text-muted mt-3">Todo lo que necesitas para que tu evento salga perfecto. Toca un servicio para ver todo lo que incluye.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 justify-content-center">
            @forelse ($servicios as $servicio)
                <div class="col">
                    <div class="card tarjeta-servicio h-100 text-center shadow-sm">
                        <div class="card-body p-4 d-flex flex-column">
                            <i class="bi {{ $iconos[$loop->index % count($iconos)] }} icono-servicio"></i>
                            <h5 class="card-title mt-3">{{ $servicio->nombre }}</h5>
                            <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($servicio->descripcion, 110) }}</p>
                            <div class="mt-auto pt-2 fw-semibold" style="color: var(--color-principal);">
                                Desde L. {{ number_format($servicio->precio_base, 2) }}
                            </div>
                            <button type="button" class="btn btn-acento btn-sm mt-3 stretched-link"
                                    data-bs-toggle="modal" data-bs-target="#modalDetalle" data-clave="s-{{ $servicio->id }}">
                                <i class="bi bi-eye"></i> Ver detalle y reservar
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">Pronto publicaremos nuestros servicios.</div>
            @endforelse
        </div>
    </div>
</section>