@extends('layouts.panel')

@section('titulo', 'Paquetes de eventos')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por nombre">
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        @if (auth()->user()->esAdmin())
            <a href="{{ route('paquetes.create') }}" class="btn btn-acento"><i class="bi bi-plus-lg"></i> Nuevo paquete</a>
        @endif
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Nombre</th><th>Servicios incluidos</th><th>Precio</th><th>Duración</th><th>Estado</th>@if (auth()->user()->esAdmin())<th class="text-end">Acciones</th>@endif</tr></thead>
                <tbody>
                    @forelse ($paquetes as $paquete)
                        <tr>
                            <td class="fw-semibold">{{ $paquete->nombre }}</td>
                            <td>
                                @foreach ($paquete->servicios as $servicio)
                                    <span class="badge text-bg-light border">{{ $servicio->nombre }}</span>
                                @endforeach
                            </td>
                            <td>L. {{ number_format($paquete->precio, 2) }}</td>
                            <td>{{ $paquete->duracion }} h</td>
                            <td><span class="badge text-bg-{{ $paquete->estado === 'activo' ? 'success' : 'secondary' }}">{{ ucfirst($paquete->estado) }}</span></td>
                            @if (auth()->user()->esAdmin())
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('paquetes.edit', $paquete) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                            data-action="{{ route('paquetes.destroy', $paquete) }}" data-nombre="{{ $paquete->nombre }}"><i class="bi bi-trash"></i></button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No hay paquetes para mostrar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $paquetes->links() }}</div>
@endsection