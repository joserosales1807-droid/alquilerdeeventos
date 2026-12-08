@extends('layouts.panel')

@section('titulo', 'Servicios')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por nombre">
            <select name="estado" class="form-select" style="width:auto">
                <option value="">Todos</option>
                <option value="activo" @selected(request('estado') === 'activo')>Activos</option>
                <option value="inactivo" @selected(request('estado') === 'inactivo')>Inactivos</option>
            </select>
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        @if (auth()->user()->esAdmin())
            <a href="{{ route('servicios.create') }}" class="btn btn-acento"><i class="bi bi-plus-lg"></i> Nuevo servicio</a>
        @endif
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Nombre</th><th>Descripción</th><th>Precio base</th><th>Duración</th><th>Estado</th>@if (auth()->user()->esAdmin())<th class="text-end">Acciones</th>@endif</tr></thead>
                <tbody>
                    @forelse ($servicios as $servicio)
                        <tr>
                            <td class="fw-semibold">{{ $servicio->nombre }}</td>
                            <td class="text-muted">{{ \Illuminate\Support\Str::limit($servicio->descripcion, 70) }}</td>
                            <td>L. {{ number_format($servicio->precio_base, 2) }}</td>
                            <td>{{ $servicio->duracion_estimada }} h</td>
                            <td><span class="badge text-bg-{{ $servicio->estado === 'activo' ? 'success' : 'secondary' }}">{{ ucfirst($servicio->estado) }}</span></td>
                            @if (auth()->user()->esAdmin())
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('servicios.edit', $servicio) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                            data-action="{{ route('servicios.destroy', $servicio) }}" data-nombre="{{ $servicio->nombre }}"><i class="bi bi-trash"></i></button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No hay servicios para mostrar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $servicios->links() }}</div>
@endsection