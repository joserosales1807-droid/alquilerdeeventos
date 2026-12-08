@extends('layouts.panel')

@section('titulo', 'Consultas Eloquent')

@section('contenido')
    <form method="GET" class="card shadow-sm border-0 mb-4">
        <div class="card-body row g-3 align-items-end">
            <div class="col-md-3"><label class="form-label">Desde</label><input type="date" name="desde" value="{{ $desde }}" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Hasta</label><input type="date" name="hasta" value="{{ $hasta }}" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Fecha del evento</label><input type="date" name="fecha" value="{{ $fecha }}" class="form-control"></div>
            <div class="col-md-3"><button class="btn btn-acento w-100"><i class="bi bi-funnel"></i> Aplicar</button></div>
        </div>
    </form>

    <div class="row row-cols-1 row-cols-xl-2 g-3">
        @foreach ($consultas as $i => [$metodo, $descripcion, $filas])
            <div class="col">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white">
                        <span class="badge text-bg-dark me-1">{{ $i + 1 }}</span><code>{{ $metodo }}</code>
                        <div class="text-muted small">{{ $descripcion }}</div>
                    </div>
                    <ul class="list-group list-group-flush small">
                        @forelse ($filas as $fila)
                            <li class="list-group-item">{{ $fila }}</li>
                        @empty
                            <li class="list-group-item text-muted">Sin resultados.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
@endsection