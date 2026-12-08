@extends('layouts.panel')

@section('titulo', 'Empleados y administradores')

@section('contenido')
    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Usuarios del sistema</h5>
        <a href="{{ route('usuarios.create') }}" class="btn btn-acento"><i class="bi bi-plus-lg"></i> Registrar usuario</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->name }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td><span class="badge text-bg-{{ $usuario->rol === 'administrador' ? 'dark' : 'secondary' }}">{{ ucfirst($usuario->rol) }}</span></td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                        data-action="{{ route('usuarios.destroy', $usuario) }}" data-nombre="{{ $usuario->name }}"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $usuarios->links() }}</div>
@endsection