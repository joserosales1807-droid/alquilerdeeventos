@extends('layouts.panel')

@section('titulo', 'Detalle del cliente')

@section('contenido')
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <h5 class="mb-3">{{ $cliente->nombre }}
                <span class="badge text-bg-{{ $cliente->estado === 'activo' ? 'success' : 'secondary' }}">{{ ucfirst($cliente->estado) }}</span>
            </h5>
            <div class="row g-2">
                <div class="col-md-4"><span class="text-muted">Identidad:</span> {{ $cliente->identidad }}</div>
                <div class="col-md-4"><span class="text-muted">Teléfono:</span> {{ $cliente->telefono }}</div>
                <div class="col-md-4"><span class="text-muted">Correo:</span> {{ $cliente->correo }}</div>
                <div class="col-12"><span class="text-muted">Dirección:</span> {{ $cliente->direccion }}</div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-semibold">Reservas del cliente</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Fecha</th><th>Lugar</th><th>Paquete</th><th>Total</th><th>Estado</th></tr></thead>
                <tbody>
                    @forelse ($cliente->reservas as $reserva)
                        <tr>
                            <td><a href="{{ route('reservas.show', $reserva) }}">{{ $reserva->fecha_evento }}</a></td>
                            <td>{{ $reserva->lugar_evento }}</td>
                            <td>{{ $reserva->paquete->nombre ?? 'Sin paquete' }}</td>
                            <td>L. {{ number_format($reserva->total, 2) }}</td>
                            <td>{{ ucfirst($reserva->estado) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted text-center py-3">Este cliente aún no tiene reservas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left"></i> Volver</a>
@endsection