@push('estilos')
<style>
    .galeria img { width: 100%; height: 230px; object-fit: cover; border-radius: .5rem; transition: transform .25s; }
    .galeria img:hover { transform: scale(1.03); }
</style>
@endpush

<section id="galeria" class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="titulo-seccion">Galería</h2>
            <div class="linea"></div>
            <p class="text-muted mt-3">Algunos de los eventos que hemos realizado.</p>
        </div>

        <div class="row g-3 galeria">
            <div class="col-6 col-md-4"><img src="https://picsum.photos/seed/evento1/600/450" alt="Evento corporativo" loading="lazy"></div>
            <div class="col-6 col-md-4"><img src="https://picsum.photos/seed/evento2/600/450" alt="Celebración de boda" loading="lazy"></div>
            <div class="col-6 col-md-4"><img src="https://picsum.photos/seed/evento3/600/450" alt="Montaje de escenario" loading="lazy"></div>
            <div class="col-6 col-md-4"><img src="https://picsum.photos/seed/evento4/600/450" alt="Decoración de salón" loading="lazy"></div>
            <div class="col-6 col-md-4"><img src="https://picsum.photos/seed/evento5/600/450" alt="Iluminación de evento" loading="lazy"></div>
            <div class="col-6 col-md-4"><img src="https://picsum.photos/seed/evento6/600/450" alt="Mesas para banquete" loading="lazy"></div>
        </div>
    </div>
</section>