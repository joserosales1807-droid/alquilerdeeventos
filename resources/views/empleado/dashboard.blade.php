@extends('layouts.panel')

@section('titulo', 'Panel del empleado')

@section('contenido')
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0"><div class="card-body">
                <div class="text-muted">Eventos de hoy</div>
                <div class="fs-2 fw-bold">{{ $reservasHoy }}</div>
            </div></div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0"><div class="card-body">
                <div class="text-muted">Reservas pendientes</div>
                <div class="fs-2 fw-bold">{{ $pendientes }}</div>
            </div></div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-semibold">Próximos eventos</div>
        <ul class="list-group list-group-flush">
            @forelse ($proximas as $reserva)
                <li class="list-group-item d-flex justify-content-between">
                    <a href="{{ route('reservas.show', $reserva) }}" class="text-decoration-none">{{ $reserva->cliente->nombre }} · {{ $reserva->lugar_evento }}</a>
                    <span class="text-muted">{{ $reserva->fecha_evento }}</span>
                </li>
            @empty
                <li class="list-group-item text-muted">No hay eventos próximos.</li>
            @endforelse
        </ul>
    </div>
@endsection