@extends('layouts.panel')

@section('titulo', 'Mobiliario y equipos')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por nombre">
            <select name="categoria" class="form-select" style="width:auto">
                <option value="">Todas las categorías</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria }}" @selected(request('categoria') === $categoria)>{{ $categoria }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        @if (auth()->user()->esAdmin())
            <a href="{{ route('mobiliarios.create') }}" class="btn btn-acento"><i class="bi bi-plus-lg"></i> Nuevo equipo</a>
        @endif
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Nombre</th><th>Categoría</th><th>Disponibilidad</th><th>Precio de alquiler</th><th>Estado</th>@if (auth()->user()->esAdmin())<th class="text-end">Acciones</th>@endif</tr></thead>
                <tbody>
                    @forelse ($mobiliarios as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->nombre }}</td>
                            <td>{{ $item->categoria }}</td>
                            <td>
                                <span class="badge text-bg-{{ $item->cantidad_disponible > 0 ? 'success' : 'danger' }}">{{ $item->cantidad_disponible }}</span>
                                <span class="text-muted">de {{ $item->cantidad_total }}</span>
                            </td>
                            <td>L. {{ number_format($item->precio_alquiler, 2) }}</td>
                            <td><span class="badge text-bg-{{ $item->estado === 'activo' ? 'success' : 'secondary' }}">{{ ucfirst($item->estado) }}</span></td>
                            @if (auth()->user()->esAdmin())
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('mobiliarios.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                            data-action="{{ route('mobiliarios.destroy', $item) }}" data-nombre="{{ $item->nombre }}"><i class="bi bi-trash"></i></button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No hay equipos para mostrar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $mobiliarios->links() }}</div>
@endsection