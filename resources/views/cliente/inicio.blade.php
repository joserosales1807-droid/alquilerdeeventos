@extends('layouts.panel')

@section('titulo', 'Mis reservas')

@section('contenido')
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5>Hola, {{ auth()->user()->name }}</h5>
            <p class="text-muted">Estas son tus reservas registradas.</p>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Fecha</th><th>Lugar</th><th>Paquete</th><th>Estado</th></tr></thead>
                    <tbody>
                        @forelse ($reservas as $reserva)
                            <tr>
                                <td>{{ $reserva->fecha_evento }}</td>
                                <td>{{ $reserva->lugar_evento }}</td>
                                <td>{{ $reserva->paquete->nombre ?? 'Sin paquete' }}</td>
                                <td><span class="badge text-bg-secondary">{{ ucfirst($reserva->estado) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">Aún no tienes reservas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection