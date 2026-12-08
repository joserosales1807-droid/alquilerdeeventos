@extends('layouts.panel')

@section('titulo', $reserva->exists ? 'Editar reserva' : 'Nueva reserva')

@section('contenido')
    <div class="card shadow-sm border-0" style="max-width: 820px;">
        <div class="card-body p-4">
            <form method="POST" action="{{ $reserva->exists ? route('reservas.update', $reserva) : route('reservas.store') }}">
                @csrf
                @if ($reserva->exists) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Cliente</label>
                        <select name="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror">
                            <option value="">Selecciona un cliente</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}" @selected(old('cliente_id', $reserva->cliente_id) == $cliente->id)>{{ $cliente->nombre }}</option>
                            @endforeach
                        </select>
                        @error('cliente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Paquete (opcional)</label>
                        <select name="paquete_id" id="paquete_id" class="form-select @error('paquete_id') is-invalid @enderror">
                            <option value="">Sin paquete</option>
                            @foreach ($paquetes as $paquete)
                                <option value="{{ $paquete->id }}" data-precio="{{ $paquete->precio }}" @selected(old('paquete_id', $reserva->paquete_id) == $paquete->id)>{{ $paquete->nombre }} — L. {{ number_format($paquete->precio, 2) }}</option>
                            @endforeach
                        </select>
                        @error('paquete_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Fecha del evento</label>
                        <input type="date" name="fecha_evento" value="{{ old('fecha_evento', $reserva->fecha_evento) }}" class="form-control @error('fecha_evento') is-invalid @enderror">
                        @error('fecha_evento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Hora de inicio</label>
                        <input type="time" name="hora_inicio" value="{{ old('hora_inicio', $reserva->hora_inicio ? substr($reserva->hora_inicio, 0, 5) : '') }}" class="form-control @error('hora_inicio') is-invalid @enderror">
                        @error('hora_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Hora de finalización</label>
                        <input type="time" name="hora_finalizacion" value="{{ old('hora_finalizacion', $reserva->hora_finalizacion ? substr($reserva->hora_finalizacion, 0, 5) : '') }}" class="form-control @error('hora_finalizacion') is-invalid @enderror">
                        @error('hora_finalizacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Lugar del evento</label>
                        <input type="text" name="lugar_evento" value="{{ old('lugar_evento', $reserva->lugar_evento) }}" class="form-control @error('lugar_evento') is-invalid @enderror">
                        @error('lugar_evento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Cantidad de invitados</label>
                        <input type="number" min="1" name="cantidad_invitados" value="{{ old('cantidad_invitados', $reserva->cantidad_invitados) }}" class="form-control @error('cantidad_invitados') is-invalid @enderror">
                        @error('cantidad_invitados') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Total (L.)</label>
                        <input type="number" step="0.01" min="0" id="total" name="total" value="{{ old('total', $reserva->total) }}" class="form-control @error('total') is-invalid @enderror">
                        @error('total') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select @error('estado') is-invalid @enderror">
                            @foreach (['pendiente', 'confirmada', 'cancelada', 'finalizada'] as $estado)
                                <option value="{{ $estado }}" @selected(old('estado', $reserva->estado) === $estado)>{{ ucfirst($estado) }}</option>
                            @endforeach
                        </select>
                        @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-acento"><i class="bi bi-check-lg"></i> Guardar</button>
                    <a href="{{ route('reservas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('paquete_id').addEventListener('change', function () {
        var precio = this.options[this.selectedIndex].dataset.precio;
        if (precio) { document.getElementById('total').value = precio; }
    });
</script>
@endpush