@extends('layouts.panel')

@section('titulo', 'Pagos')

@section('contenido')
    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Pagos registrados</h5>
        <a href="{{ route('pagos.create') }}" class="btn btn-acento"><i class="bi bi-plus-lg"></i> Registrar pago</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Fecha</th><th>Cliente</th><th>Reserva</th><th>Método</th><th>Referencia</th><th class="text-end">Monto</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    @forelse ($pagos as $pago)
                        <tr>
                            <td>{{ $pago->fecha_pago }}</td>
                            <td class="fw-semibold">{{ $pago->reserva->cliente->nombre }}</td>
                            <td><a href="{{ route('reservas.show', $pago->reserva) }}">#{{ $pago->reserva_id }} · {{ $pago->reserva->fecha_evento }}</a></td>
                            <td>{{ $pago->metodo_pago }}</td>
                            <td>{{ $pago->referencia ?? '—' }}</td>
                            <td class="text-end">L. {{ number_format($pago->monto, 2) }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('pagos.edit', $pago) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                @if (auth()->user()->esAdmin())
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                            data-action="{{ route('pagos.destroy', $pago) }}" data-nombre="el pago de L. {{ number_format($pago->monto, 2) }}"><i class="bi bi-trash"></i></button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No hay pagos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $pagos->links() }}</div>
@endsection