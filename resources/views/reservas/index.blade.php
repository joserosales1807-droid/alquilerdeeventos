@extends('layouts.panel')

@section('titulo', 'Reservas y eventos')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cliente o identidad">
            <select name="estado" class="form-select" style="width:auto">
                <option value="">Todos los estados</option>
                @foreach (['pendiente', 'confirmada', 'cancelada', 'finalizada'] as $estado)
                    <option value="{{ $estado }}" @selected(request('estado') === $estado)>{{ ucfirst($estado) }}</option>
                @endforeach
            </select>
            <input type="date" name="fecha" value="{{ request('fecha') }}" class="form-control" style="width:auto">
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('reservas.create') }}" class="btn btn-acento"><i class="bi bi-plus-lg"></i> Nueva reserva</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Cliente</th><th>Fecha</th><th>Lugar</th><th>Paquete / servicio</th><th>Total</th><th>Saldo</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    @forelse ($reservas as $reserva)
                        @php $saldo = max(0, $reserva->total - ($reserva->pagos_sum_monto ?? 0)); @endphp
                        <tr>
                            <td class="fw-semibold">{{ $reserva->cliente->nombre }}</td>
                            <td>{{ $reserva->fecha_evento }}</td>
                            <td>{{ $reserva->lugar_evento }}</td>
                            <td>{{ $reserva->paquete->nombre ?? $reserva->servicio->nombre ?? '—' }}</td>
                            <td>L. {{ number_format($reserva->total, 2) }}</td>
                            <td>L. {{ number_format($saldo, 2) }}</td>
                            <td>
                                @php $color = ['pendiente' => 'warning', 'confirmada' => 'success', 'cancelada' => 'danger', 'finalizada' => 'secondary'][$reserva->estado] ?? 'secondary'; @endphp
                                <span class="badge text-bg-{{ $color }}">{{ ucfirst($reserva->estado) }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('reservas.show', $reserva) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('reservas.edit', $reserva) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                @if (auth()->user()->esAdmin())
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                            data-action="{{ route('reservas.destroy', $reserva) }}" data-nombre="la reserva de {{ $reserva->cliente->nombre }}"><i class="bi bi-trash"></i></button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No hay reservas para mostrar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $reservas->links() }}</div>
@endsection