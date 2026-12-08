@extends('layouts.panel')

@section('titulo', 'Mis reservas')

@section('contenido')
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                <div>
                    <h5 class="mb-1">Hola, {{ auth()->user()->name }}</h5>
                    <p class="text-muted mb-0">Estas son tus reservas registradas.</p>
                </div>
                <a href="{{ route('cliente.reservar') }}" class="btn btn-acento"><i class="bi bi-plus-lg"></i> Nueva reserva</a>
            </div>

            <div class="table-responsive mt-3">
                <table class="table align-middle">
                    <thead><tr><th>Fecha</th><th>Lugar</th><th>Reservaste</th><th>Total</th><th>Estado</th></tr></thead>
                    <tbody>
                        @forelse ($reservas as $reserva)
                            <tr>
                                <td>{{ $reserva->fecha_evento }}</td>
                                <td>{{ $reserva->lugar_evento }}</td>
                                <td>{{ $reserva->paquete->nombre ?? $reserva->servicio->nombre ?? 'Sin paquete' }}</td>
                                <td>L. {{ number_format($reserva->total, 2) }}</td>
                                <td><span class="badge text-bg-secondary">{{ ucfirst($reserva->estado) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted">Aún no tienes reservas. <a href="{{ route('cliente.reservar') }}">Haz tu primera reserva</a>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection