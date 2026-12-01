@push('estilos')
<style>
    .contacto { background: var(--color-principal); color: #fff; }
    .contacto .bi { color: var(--color-acento); }
    .contacto .btn .bi { color: inherit; }
</style>
@endpush

<section id="contacto" class="contacto py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Contáctanos</h2>
            <div class="linea"></div>
            <p class="mt-3 opacity-75">¿Quieres cotizar tu evento? Escríbenos y te respondemos a la brevedad.</p>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-4">
                <i class="bi bi-geo-alt-fill fs-1"></i>
                <h5 class="mt-2">Ubicación</h5>
                <p class="opacity-75 mb-0">San Pedro Sula, Cortés, Honduras</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-telephone-fill fs-1"></i>
                <h5 class="mt-2">Teléfono</h5>
                <p class="opacity-75 mb-0">+504 0000-0000</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-envelope-fill fs-1"></i>
                <h5 class="mt-2">Correo</h5>
                <p class="opacity-75 mb-0">info@eventoselite.com</p>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="https://wa.me/50400000000?text=Hola,%20quiero%20solicitar%20informaci%C3%B3n%20sobre%20sus%20servicios"
               class="btn btn-acento btn-lg me-2 mb-2" target="_blank" rel="noopener">
                <i class="bi bi-whatsapp"></i> Solicitar información
            </a>
            <a href="mailto:info@eventoselite.com?subject=Consulta%20de%20servicios"
               class="btn btn-outline-light btn-lg mb-2">
                <i class="bi bi-envelope"></i> Escribir por correo
            </a>
        </div>
    </div>
</section>