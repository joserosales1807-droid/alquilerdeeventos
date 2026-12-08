@push('estilos')
<style>
    .contacto { background: var(--color-principal); color: #fff; }
    .contacto .bi { color: var(--color-acento); }
    .contacto .btn .bi { color: inherit; }
</style>
@endpush

@php
    $correo = 'eventoselite0101@gmail.com';
    $asunto = 'Solicitud de cotización de evento';
    $cuerpo = "Hola, quiero cotizar un evento.\r\n\r\n"
        . "Nombre completo:\r\n"
        . "Teléfono:\r\n"
        . "Tipo de evento (boda, cumpleaños, corporativo...):\r\n"
        . "Servicio o paquete de interés:\r\n"
        . "Fecha del evento:\r\n"
        . "Cantidad de invitados:\r\n"
        . "Lugar del evento:\r\n"
        . "Comentarios adicionales:\r\n\r\n"
        . "Gracias.";

    // Abre la app de correo del dispositivo con la plantilla ya escrita
    $mailto = 'mailto:'.$correo.'?subject='.rawurlencode($asunto).'&body='.rawurlencode($cuerpo);
    // Alternativa: abre Gmail en el navegador (para PCs sin app de correo configurada)
    $gmail = 'https://mail.google.com/mail/?view=cm&fs=1&to='.rawurlencode($correo).'&su='.rawurlencode($asunto).'&body='.rawurlencode($cuerpo);
@endphp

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
                <p class="opacity-75 mb-0">La Ceiba Atlantida, Honduras</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-telephone-fill fs-1"></i>
                <h5 class="mt-2">Teléfono</h5>
                <p class="opacity-75 mb-0">+504 9298-0391</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-envelope-fill fs-1"></i>
                <h5 class="mt-2">Correo</h5>
                <p class="opacity-75 mb-0">{{ $correo }}</p>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="https://wa.me/50492980391?text=Hola,%20quiero%20solicitar%20informaci%C3%B3n%20sobre%20sus%20servicios"
               class="btn btn-acento btn-lg me-2 mb-2" target="_blank" rel="noopener">
                <i class="bi bi-whatsapp"></i> Solicitar información
            </a>
            <a href="{{ $mailto }}" class="btn btn-outline-light btn-lg mb-2">
                <i class="bi bi-envelope"></i> Cotizar por correo
            </a>
            <div class="mt-2">
                <a href="{{ $gmail }}" target="_blank" rel="noopener" class="link-light small opacity-75">
                    ¿No se abre tu correo? Abrir en Gmail
                </a>
            </div>
        </div>
    </div>
</section>