@push('estilos')
<style>
    .galeria img { width: 100%; aspect-ratio: 4 / 5; object-fit: cover; border-radius: .5rem; box-shadow: 0 4px 14px rgba(0, 0, 0, .12); transition: transform .25s; }
    .galeria img:hover { transform: scale(1.03); }
</style>
@endpush

@php
    $fotos = [
        ['galeria-1.jpg', 'Decoración elegante de boda en dorado y blanco'],
        ['galeria-2.jpg', 'Mesa decorada con hojas tropicales y ambiente verde'],
        ['galeria-3.jpg', 'Montaje de graduación en azul y blanco'],
        ['galeria-4.jpg', 'Escenario con arco de hojas y pista de baile'],
        ['galeria-5.jpg', 'Ceremonia con sillas doradas y arreglos florales'],
        ['galeria-6.jpg', 'Salón amplio con iluminación ambiental'],
    ];
@endphp

<section id="galeria" class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="titulo-seccion">Galería</h2>
            <div class="linea"></div>
            <p class="text-muted mt-3">Algunos de los eventos que hemos realizado.</p>
        </div>

        <div class="row g-3 galeria">
            @foreach ($fotos as [$archivo, $descripcion])
                <div class="col-6 col-md-4">
                    <img src="{{ asset('img/galeria/'.$archivo) }}" alt="{{ $descripcion }}" loading="lazy">
                </div>
            @endforeach
        </div>
    </div>
</section>