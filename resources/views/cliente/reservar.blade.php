@extends('layouts.panel')

@section('titulo', 'Nueva reserva')

@section('contenido')
    <div class="card shadow-sm border-0" style="max-width: 820px;">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('cliente.reservar.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">¿Qué deseas reservar?</label>
                        <select name="item" id="item" class="form-select @error('item') is-invalid @enderror">
                            <option value="">Selecciona un servicio o paquete</option>
                            <optgroup label="Paquetes">
                                @foreach ($paquetes as $paquete)
                                    <option value="p-{{ $paquete->id }}" data-precio="{{ $paquete->precio }}" data-personas="{{ $paquete->capacidad_personas }}" data-horas="{{ $paquete->duracion }}"
                                            @selected(old('item', $item) === 'p-'.$paquete->id)>{{ $paquete->nombre }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Servicios">
                                @foreach ($servicios as $servicio)
                                    <option value="s-{{ $servicio->id }}" data-precio="{{ $servicio->precio_base }}" data-personas="{{ $servicio->capacidad_personas }}" data-horas="{{ $servicio->duracion_estimada }}"
                                            @selected(old('item', $item) === 's-'.$servicio->id)>{{ $servicio->nombre }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                        @error('item') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div id="resumen" class="form-text"></div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Fecha del evento</label>
                        <input type="date" name="fecha_evento" min="{{ now()->toDateString() }}" value="{{ old('fecha_evento') }}" class="form-control @error('fecha_evento') is-invalid @enderror">
                        @error('fecha_evento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Hora de inicio</label>
                        <input type="time" name="hora_inicio" value="{{ old('hora_inicio') }}" class="form-control @error('hora_inicio') is-invalid @enderror">
                        @error('hora_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Hora de finalización</label>
                        <input type="time" name="hora_finalizacion" value="{{ old('hora_finalizacion') }}" class="form-control @error('hora_finalizacion') is-invalid @enderror">
                        @error('hora_finalizacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Lugar del evento</label>
                        <input type="text" name="lugar_evento" value="{{ old('lugar_evento') }}" class="form-control @error('lugar_evento') is-invalid @enderror">
                        @error('lugar_evento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Cantidad de invitados</label>
                        <input type="number" min="1" name="cantidad_invitados" id="invitados" value="{{ old('cantidad_invitados') }}" class="form-control @error('cantidad_invitados') is-invalid @enderror">
                        @error('cantidad_invitados') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    @unless ($cliente)
                        <div class="col-12">
                            <hr>
                            <h6 class="fw-bold">Completa tus datos de cliente</h6>
                            <p class="text-muted small mb-0">Los necesitamos solo esta vez para registrar tu reserva.</p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Identidad</label>
                            <input type="text" name="identidad" value="{{ old('identidad') }}" class="form-control @error('identidad') is-invalid @enderror">
                            @error('identidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" value="{{ old('telefono') }}" class="form-control @error('telefono') is-invalid @enderror">
                            @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Dirección</label>
                            <input type="text" name="direccion" value="{{ old('direccion') }}" class="form-control @error('direccion') is-invalid @enderror">
                            @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endunless
                </div>

                <div class="mt-4">
                    <button class="btn btn-acento"><i class="bi bi-calendar-check"></i> Enviar reserva</button>
                    <a href="{{ route('cliente.inicio') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const select = document.getElementById('item');
    const resumen = document.getElementById('resumen');

    function actualizarResumen() {
        const opcion = select.options[select.selectedIndex];
        if (!opcion || !opcion.dataset.precio) { resumen.textContent = ''; return; }
        resumen.textContent = 'Total: L. ' + Number(opcion.dataset.precio).toLocaleString('en-US', { minimumFractionDigits: 2 })
            + ' · hasta ' + opcion.dataset.personas + ' personas · duración ' + opcion.dataset.horas + ' horas';
    }

    select.addEventListener('change', actualizarResumen);
    actualizarResumen();
</script>
@endpush