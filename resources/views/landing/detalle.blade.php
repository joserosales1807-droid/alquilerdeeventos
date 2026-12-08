@php
    $usuario = auth()->user();
    // invitado = sin sesión | cliente = cliente registrado | personal = administrador o empleado
    $modo = ! $usuario ? 'invitado' : ($usuario->rol === 'cliente' ? 'cliente' : 'personal');

    $detalles = [];

    foreach ($servicios as $servicio) {
        $detalles['s-'.$servicio->id] = [
            'tipo'        => 'Servicio',
            'nombre'      => $servicio->nombre,
            'descripcion' => $servicio->descripcion,
            'incluye'     => $servicio->incluyeLista(),
            'personas'    => (int) $servicio->capacidad_personas,
            'horas'       => (int) $servicio->duracion_estimada,
            'precio'      => (float) $servicio->precio_base,
        ];
    }

    foreach ($paquetes as $paquete) {
        $detalles['p-'.$paquete->id] = [
            'tipo'        => 'Paquete',
            'nombre'      => $paquete->nombre,
            'descripcion' => $paquete->descripcion,
            'incluye'     => $paquete->servicios->pluck('nombre')->all(),
            'personas'    => (int) $paquete->capacidad_personas,
            'horas'       => (int) $paquete->duracion,
            'precio'      => (float) $paquete->precio,
        ];
    }

    $rutas = [
        'reservar' => url('/mi-cuenta/reservar'),
        'registro' => route('register'),
        'login'    => route('login'),
        'panel'    => url('/dashboard'),
    ];
@endphp

@push('estilos')
<style>
    #modalDetalle .modal-header { background: var(--color-oscuro); color: #fff; }
    #modalDetalle .dato { background: #f6f2fa; border-radius: .75rem; padding: .9rem .5rem; height: 100%; }
    #modalDetalle .dato .bi { font-size: 1.5rem; color: var(--color-principal); }
    #modalDetalle .dato strong { display: block; color: var(--color-oscuro); }
</style>
@endpush

<div class="modal fade" id="modalDetalle" tabindex="-1" aria-labelledby="detalleTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content border-0">
            <div class="modal-header">
                <div>
                    <span class="badge text-bg-warning mb-1" id="detalleTipo"></span>
                    <h5 class="modal-title" id="detalleTitulo"></h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <p class="text-muted" id="detalleDescripcion"></p>

                <div class="row g-3 text-center mb-4">
                    <div class="col-12 col-sm-4">
                        <div class="dato"><i class="bi bi-people-fill"></i><small class="text-muted">Para cuántas personas</small><strong id="detallePersonas"></strong></div>
                    </div>
                    <div class="col-6 col-sm-4">
                        <div class="dato"><i class="bi bi-clock-fill"></i><small class="text-muted">Duración</small><strong id="detalleHoras"></strong></div>
                    </div>
                    <div class="col-6 col-sm-4">
                        <div class="dato"><i class="bi bi-cash-coin"></i><small class="text-muted">Precio desde</small><strong id="detallePrecio"></strong></div>
                    </div>
                </div>

                <h6 class="fw-bold">¿Qué incluye?</h6>
                <ul class="list-unstyled mb-3" id="detalleIncluye"></ul>

                {{-- Cotizar ya --}}
                <div class="border rounded p-3 bg-light d-none" id="panelCotizar">
                    <h6 class="fw-bold mb-2"><i class="bi bi-calculator"></i> Cotizar ya</h6>
                    <label for="cotInvitados" class="form-label">¿Cuántas personas asistirán?</label>
                    <input type="number" min="1" id="cotInvitados" class="form-control" placeholder="Ej: 80">
                    <div class="alert py-2 mt-3 mb-0 d-none" id="cotResultado"></div>
                    <a id="cotWhatsapp" href="#" target="_blank" rel="noopener" class="btn btn-success btn-sm mt-3">
                        <i class="bi bi-whatsapp"></i> Pedir mi cotización por WhatsApp
                    </a>
                </div>

                {{-- Reservar ya: quien NO es cliente registrado --}}
                <div class="alert alert-warning mb-0 d-none" id="panelRegistro">
                    <h6 class="alert-heading fw-bold"><i class="bi bi-person-exclamation"></i> No eres cliente registrado</h6>
                    <p class="mb-3">Regístrate aquí para poder realizar tu reserva.</p>
                    <a href="{{ $rutas['registro'] }}" class="btn btn-acento btn-sm"><i class="bi bi-person-plus"></i> Registrarme como cliente</a>
                    <a href="#" id="linkLogin" class="btn btn-outline-dark btn-sm"><i class="bi bi-box-arrow-in-right"></i> Ya tengo cuenta</a>
                </div>

                {{-- Reservar ya: administrador o empleado con sesión iniciada --}}
                <div class="alert alert-info mb-0 d-none" id="panelPersonal">
                    <p class="mb-3">Entraste como personal de la empresa. Las reservas de los clientes se registran desde el panel.</p>
                    <a href="{{ $rutas['panel'] }}" class="btn btn-acento btn-sm"><i class="bi bi-speedometer2"></i> Ir a mi panel</a>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" id="btnCotizar"><i class="bi bi-calculator"></i> Cotizar ya</button>
                <a href="#" class="btn btn-acento" id="btnReservar"><i class="bi bi-calendar-check"></i> Reservar ya</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const DETALLES = {{ \Illuminate\Support\Js::from($detalles) }};
    const MODO = {{ \Illuminate\Support\Js::from($modo) }};
    const RUTAS = {{ \Illuminate\Support\Js::from($rutas) }};
    const WHATSAPP = '50492980391';

    const $ = (id) => document.getElementById(id);
    const modal = $('modalDetalle');
    const paneles = ['panelCotizar', 'panelRegistro', 'panelPersonal'];
    let clave = null;

    const lempiras = (n) => 'L. ' + Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    function mostrar(id) {
        paneles.forEach((p) => $(p).classList.toggle('d-none', p !== id));
        $(id).scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function actualizarWhatsapp() {
        const d = DETALLES[clave];
        if (!d) return;
        const n = parseInt($('cotInvitados').value, 10);
        let mensaje = 'Hola, quiero cotizar el ' + d.tipo.toLowerCase() + ' "' + d.nombre + '"';
        if (n > 0) mensaje += ' para ' + n + ' personas';
        $('cotWhatsapp').href = 'https://wa.me/' + WHATSAPP + '?text=' + encodeURIComponent(mensaje + '.');
    }

    modal.addEventListener('show.bs.modal', (evento) => {
        clave = evento.relatedTarget.getAttribute('data-clave');
        const d = DETALLES[clave];
        if (!d) return;

        $('detalleTipo').textContent = d.tipo;
        $('detalleTitulo').textContent = d.nombre;
        $('detalleDescripcion').textContent = d.descripcion;
        $('detallePersonas').textContent = 'Hasta ' + d.personas + ' personas';
        $('detalleHoras').textContent = d.horas + (d.horas === 1 ? ' hora' : ' horas');
        $('detallePrecio').textContent = lempiras(d.precio);

        const lista = $('detalleIncluye');
        lista.replaceChildren();
        const items = d.incluye.length ? d.incluye : ['Consulta con nuestro equipo el detalle de este servicio.'];
        items.forEach((texto) => {
            const li = document.createElement('li');
            li.className = 'mb-2';
            const icono = document.createElement('i');
            icono.className = 'bi bi-check-circle-fill text-success me-2';
            li.append(icono, texto);
            lista.append(li);
        });

        paneles.forEach((p) => $(p).classList.add('d-none'));
        $('cotInvitados').value = '';
        $('cotResultado').classList.add('d-none');

        // Cliente registrado: va directo al formulario de reserva con este servicio/paquete ya elegido
        $('btnReservar').href = MODO === 'cliente' ? RUTAS.reservar + '?item=' + clave : '#';
        // Si ya tiene cuenta, al iniciar sesión vuelve al formulario de reserva
        $('linkLogin').href = RUTAS.reservar + '?item=' + clave;
        actualizarWhatsapp();
    });

    $('btnCotizar').addEventListener('click', () => mostrar('panelCotizar'));

    $('btnReservar').addEventListener('click', (evento) => {
        if (MODO === 'cliente') return;
        evento.preventDefault();
        mostrar(MODO === 'invitado' ? 'panelRegistro' : 'panelPersonal');
    });

    $('cotInvitados').addEventListener('input', () => {
        const d = DETALLES[clave];
        const n = parseInt($('cotInvitados').value, 10);
        const caja = $('cotResultado');

        if (!n || n < 1) {
            caja.classList.add('d-none');
        } else if (n <= d.personas) {
            caja.className = 'alert alert-success py-2 mt-3 mb-0';
            caja.textContent = 'Tu evento de ' + n + ' personas entra en el precio base: ' + lempiras(d.precio) + '.';
        } else {
            caja.className = 'alert alert-info py-2 mt-3 mb-0';
            caja.textContent = 'Tu evento supera las ' + d.personas + ' personas del precio base (' + lempiras(d.precio) + '). Escríbenos y te preparamos una cotización a la medida.';
        }
        actualizarWhatsapp();
    });
})();
</script>
@endpush