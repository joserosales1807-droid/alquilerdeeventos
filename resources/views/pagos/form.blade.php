@extends('layouts.panel')

@section('titulo', $pago->exists ? 'Editar pago' : 'Registrar pago')

@section('contenido')
    <div class="card shadow-sm border-0" style="max-width: 720px;">
        <div class="card-body p-4">
            <form method="POST" action="{{ $pago->exists ? route('pagos.update', $pago) : route('pagos.store') }}">
                @csrf
                @if ($pago->exists) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Reserva</label>
                        <select name="reserva_id" class="form-select @error('reserva_id') is-invalid @enderror">
                            <option value="">Selecciona una reserva</option>
                            @foreach ($reservas as $reserva)
                                @php $saldo = max(0, $reserva->total - ($reserva->pagos_sum_monto ?? 0)); @endphp
                                <option value="{{ $reserva->id }}" @selected(old('reserva_id', $pago->reserva_id) == $reserva->id)>
                                    #{{ $reserva->id }} · {{ $reserva->cliente->nombre }} · {{ $reserva->fecha_evento }} · Saldo L. {{ number_format($saldo, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('reserva_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fecha de pago</label>
                        <input type="date" name="fecha_pago" value="{{ old('fecha_pago', $pago->fecha_pago) }}" class="form-control @error('fecha_pago') is-invalid @enderror">
                        @error('fecha_pago') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Monto (L.)</label>
                        <input type="number" step="0.01" min="0.01" name="monto" value="{{ old('monto', $pago->monto) }}" class="form-control @error('monto') is-invalid @enderror">
                        @error('monto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Método de pago</label>
                        <select name="metodo_pago" class="form-select @error('metodo_pago') is-invalid @enderror">
                            @foreach (['Efectivo', 'Transferencia', 'Tarjeta', 'Depósito'] as $metodo)
                                <option value="{{ $metodo }}" @selected(old('metodo_pago', $pago->metodo_pago) === $metodo)>{{ $metodo }}</option>
                            @endforeach
                        </select>
                        @error('metodo_pago') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Referencia (opcional)</label>
                        <input type="text" name="referencia" value="{{ old('referencia', $pago->referencia) }}" class="form-control @error('referencia') is-invalid @enderror">
                        @error('referencia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Observación (opcional)</label>
                        <input type="text" name="observacion" value="{{ old('observacion', $pago->observacion) }}" class="form-control @error('observacion') is-invalid @enderror">
                        @error('observacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-acento"><i class="bi bi-check-lg"></i> Guardar</button>
                    <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection