@extends('layouts.panel')

@section('titulo', $mobiliario->exists ? 'Editar equipo' : 'Nuevo equipo')

@section('contenido')
    <div class="card shadow-sm border-0" style="max-width: 720px;">
        <div class="card-body p-4">
            <form method="POST" action="{{ $mobiliario->exists ? route('mobiliarios.update', $mobiliario) : route('mobiliarios.store') }}">
                @csrf
                @if ($mobiliario->exists) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $mobiliario->nombre) }}" class="form-control @error('nombre') is-invalid @enderror">
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Categoría</label>
                        <input type="text" name="categoria" value="{{ old('categoria', $mobiliario->categoria) }}" class="form-control @error('categoria') is-invalid @enderror" placeholder="Sonido, Mesas...">
                        @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Descripción (opcional)</label>
                        <textarea name="descripcion" rows="2" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $mobiliario->descripcion) }}</textarea>
                        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Cantidad total</label>
                        <input type="number" min="0" name="cantidad_total" value="{{ old('cantidad_total', $mobiliario->cantidad_total) }}" class="form-control @error('cantidad_total') is-invalid @enderror">
                        @error('cantidad_total') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Disponible</label>
                        <input type="number" min="0" name="cantidad_disponible" value="{{ old('cantidad_disponible', $mobiliario->cantidad_disponible) }}" class="form-control @error('cantidad_disponible') is-invalid @enderror">
                        @error('cantidad_disponible') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Precio alquiler (L.)</label>
                        <input type="number" step="0.01" min="0" name="precio_alquiler" value="{{ old('precio_alquiler', $mobiliario->precio_alquiler) }}" class="form-control @error('precio_alquiler') is-invalid @enderror">
                        @error('precio_alquiler') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select @error('estado') is-invalid @enderror">
                            <option value="activo" @selected(old('estado', $mobiliario->estado) === 'activo')>Activo</option>
                            <option value="inactivo" @selected(old('estado', $mobiliario->estado) === 'inactivo')>Inactivo</option>
                        </select>
                        @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-acento"><i class="bi bi-check-lg"></i> Guardar</button>
                    <a href="{{ route('mobiliarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection