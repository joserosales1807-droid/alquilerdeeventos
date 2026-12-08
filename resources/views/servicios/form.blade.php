@extends('layouts.panel')

@section('titulo', $servicio->exists ? 'Editar servicio' : 'Nuevo servicio')

@section('contenido')
    <div class="card shadow-sm border-0" style="max-width: 720px;">
        <div class="card-body p-4">
            <form method="POST" action="{{ $servicio->exists ? route('servicios.update', $servicio) : route('servicios.store') }}">
                @csrf
                @if ($servicio->exists) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $servicio->nombre) }}" class="form-control @error('nombre') is-invalid @enderror">
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $servicio->descripcion) }}</textarea>
                        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">¿Qué incluye? <small class="text-muted">(un elemento por línea)</small></label>
                        <textarea name="incluye" rows="4" class="form-control @error('incluye') is-invalid @enderror" placeholder="Ej: Coordinador general en sitio&#10;Supervisión de proveedores">{{ old('incluye', $servicio->incluye) }}</textarea>
                        @error('incluye') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Precio base (L.)</label>
                        <input type="number" step="0.01" min="0" name="precio_base" value="{{ old('precio_base', $servicio->precio_base) }}" class="form-control @error('precio_base') is-invalid @enderror">
                        @error('precio_base') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Duración (horas)</label>
                        <input type="number" min="1" name="duracion_estimada" value="{{ old('duracion_estimada', $servicio->duracion_estimada) }}" class="form-control @error('duracion_estimada') is-invalid @enderror">
                        @error('duracion_estimada') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Para cuántas personas</label>
                        <input type="number" min="1" name="capacidad_personas" value="{{ old('capacidad_personas', $servicio->capacidad_personas ?? 50) }}" class="form-control @error('capacidad_personas') is-invalid @enderror">
                        @error('capacidad_personas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select @error('estado') is-invalid @enderror">
                            <option value="activo" @selected(old('estado', $servicio->estado) === 'activo')>Activo</option>
                            <option value="inactivo" @selected(old('estado', $servicio->estado) === 'inactivo')>Inactivo</option>
                        </select>
                        @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-acento"><i class="bi bi-check-lg"></i> Guardar</button>
                    <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection