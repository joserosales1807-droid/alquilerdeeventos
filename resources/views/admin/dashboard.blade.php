@extends('layouts.panel')

@section('titulo', 'Reportes y estadísticas')

@section('contenido')
    @php
        $tarjetas = [
            ['Total de clientes', $stats['clientes'], 'bi-people'],
            ['Total de reservas', $stats['reservas'], 'bi-calendar-event'],
            ['Reservas pendientes', $stats['pendientes'], 'bi-hourglass-split'],
            ['Reservas confirmadas', $stats['confirmadas'], 'bi-check-circle'],
            ['Ingresos registrados', 'L. '.number_format($stats['ingresos'], 2), 'bi-cash-coin'],
            ['Saldo pendiente', 'L. '.number_format($stats['saldo'], 2), 'bi-wallet2'],
            ['Servicios activos', $stats['servicios'], 'bi-briefcase'],
            ['Equipos disponibles', $stats['equipos'], 'bi-box-seam'],
        ];
    @endphp

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
        @foreach ($tarjetas as [$titulo, $valor, $icono])
            <div class="col">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi {{ $icono }} fs-1" style="color: var(--color-principal)"></i>
                        <div>
                            <div class="text-muted small">{{ $titulo }}</div>
                            <div class="fs-4 fw-bold">{{ $valor }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6"><div class="card shadow-sm border-0"><div class="card-body">
            <h6>Reservas por mes</h6><canvas id="gReservas" height="160"></canvas>
        </div></div></div>
        <div class="col-lg-6"><div class="card shadow-sm border-0"><div class="card-body">
            <h6>Ingresos por mes (L.)</h6><canvas id="gIngresos" height="160"></canvas>
        </div></div></div>
        <div class="col-lg-4"><div class="card shadow-sm border-0"><div class="card-body">
            <h6>Reservas por estado</h6><canvas id="gEstado" height="220"></canvas>
        </div></div></div>
        <div class="col-lg-4"><div class="card shadow-sm border-0 h-100"><div class="card-body">
            <h6>Clientes con más reservas</h6>
            <ul class="list-group list-group-flush">
                @forelse ($topClientes as $c)
                    <li class="list-group-item d-flex justify-content-between px-0"><span>{{ $c->nombre }}</span><span class="badge text-bg-secondary">{{ $c->reservas_count }}</span></li>
                @empty
                    <li class="list-group-item text-muted px-0">Sin datos.</li>
                @endforelse
            </ul>
        </div></div></div>
        <div class="col-lg-4"><div class="card shadow-sm border-0 h-100"><div class="card-body">
            <h6>Servicios más contratados</h6>
            <ul class="list-group list-group-flush">
                @forelse ($topServicios as $s)
                    <li class="list-group-item d-flex justify-content-between px-0"><span>{{ $s->nombre }}</span><span class="badge text-bg-secondary">{{ $s->total }}</span></li>
                @empty
                    <li class="list-group-item text-muted px-0">Sin datos.</li>
                @endforelse
            </ul>
        </div></div></div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-semibold">Últimas 5 reservas</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Cliente</th><th>Fecha</th><th>Lugar</th><th>Total</th><th>Estado</th></tr></thead>
                <tbody>
                    @forelse ($ultimas as $r)
                        <tr>
                            <td>{{ $r->cliente->nombre }}</td><td>{{ $r->fecha_evento }}</td><td>{{ $r->lugar_evento }}</td>
                            <td>L. {{ number_format($r->total, 2) }}</td><td>{{ ucfirst($r->estado) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted text-center py-3">Aún no hay reservas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <a href="{{ route('reportes.index') }}" class="btn btn-outline-secondary mt-3"><i class="bi bi-journal-text"></i> Ver consultas Eloquent</a>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const color = '#4a1d6b', acento = '#e0a526';
    const reservas = @json($reservasPorMes);
    const ingresos = @json($ingresosPorMes);
    const estados = @json($porEstado);

    new Chart(document.getElementById('gReservas'), {
        type: 'bar',
        data: { labels: Object.keys(reservas), datasets: [{ label: 'Reservas', data: Object.values(reservas), backgroundColor: color }] },
        options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
    new Chart(document.getElementById('gIngresos'), {
        type: 'line',
        data: { labels: Object.keys(ingresos), datasets: [{ label: 'Ingresos', data: Object.values(ingresos), borderColor: acento, backgroundColor: acento, tension: .3 }] },
        options: { scales: { y: { beginAtZero: true } } }
    });
    new Chart(document.getElementById('gEstado'), {
        type: 'doughnut',
        data: { labels: Object.keys(estados), datasets: [{ data: Object.values(estados), backgroundColor: [color, acento, '#9aa0a6', '#2e7d32'] }] }
    });
</script>
@endpush