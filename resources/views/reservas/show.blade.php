@extends('layouts.panel')

@section('titulo', 'Detalle de la reserva')

@section('contenido')
    @php
        $pagado = $reserva->pagos->sum('monto');
        $saldo = max(0, $reserva->total - $pagado);
    @endphp

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Datos del evento</span>
                    <span class="badge text-bg-secondary">{{ ucfirst($reserva->estado) }}</span>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Cliente</dt><dd class="col-sm-8">{{ $reserva->cliente->nombre }} ({{ $reserva->cliente->telefono }})</dd>
                        <dt class="col-sm-4">Fecha</dt><dd class="col-sm-8">{{ $reserva->fecha_evento }}</dd>
                        <dt class="col-sm-4">Horario</dt><dd class="col-sm-8">{{ substr($reserva->hora_inicio, 0, 5) }} a {{ substr($reserva->hora_finalizacion, 0, 5) }}</dd>
                        <dt class="col-sm-4">Lugar</dt><dd class="col-sm-8">{{ $reserva->lugar_evento }}</dd>
                        <dt class="col-sm-4">Invitados</dt><dd class="col-sm-8">{{ $reserva->cantidad_invitados }}</dd>
                                                @if ($reserva->servicio)
                            <dt class="col-sm-4">Servicio</dt><dd class="col-sm-8">{{ $reserva->servicio->nombre }}</dd>
                        @endif
                        <dt class="col-sm-4">Paquete</dt>
                        <dd class="col-sm-8">
                            {{ $reserva->paquete->nombre ?? 'Sin paquete' }}
                            @if ($reserva->paquete)
                                <div class="mt-1">
                                    @foreach ($reserva->paquete->servicios as $servicio)
                                        <span class="badge text-bg-light border">{{ $servicio->nombre }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-semibold">Pagos registrados</div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Fecha</th><th>Método</th><th>Referencia</th><th class="text-end">Monto</th></tr></thead>
                        <tbody>
                            @forelse ($reserva->pagos as $pago)
                                <tr>
                                    <td>{{ $pago->fecha_pago }}</td>
                                    <td>{{ $pago->metodo_pago }}</td>
                                    <td>{{ $pago->referencia ?? '—' }}</td>
                                    <td class="text-end">L. {{ number_format($pago->monto, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Aún no hay pagos.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between"><span class="text-muted">Total</span><strong>L. {{ number_format($reserva->total, 2) }}</strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Pagado</span><strong>L. {{ number_format($pagado, 2) }}</strong></div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5"><span>Saldo pendiente</span><strong>L. {{ number_format($saldo, 2) }}</strong></div>

                    <div class="d-grid gap-2 mt-4">
                        @if ($saldo > 0 && $reserva->estado !== 'cancelada')
                            <a href="{{ route('pagos.create', ['reserva' => $reserva->id]) }}" class="btn btn-acento"><i class="bi bi-cash-coin"></i> Registrar pago</a>
                        @endif
                        <a href="{{ route('reservas.edit', $reserva) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Editar</a>
                        @if ($reserva->estado !== 'cancelada')
                            <form method="POST" action="{{ route('reservas.cancelar', $reserva) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-outline-danger w-100"><i class="bi bi-x-circle"></i> Cancelar reserva</button>
                            </form>
                        @endif
                        <a href="{{ route('reservas.index') }}" class="btn btn-outline-secondary">Volver</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection