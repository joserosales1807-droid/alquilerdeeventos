@extends('layouts.panel')

@section('titulo', $paquete->exists ? 'Editar paquete' : 'Nuevo paquete')

@section('contenido')
    <div class="card shadow-sm border-0" style="max-width: 720px;">
        <div class="card-body p-4">
            <form method="POST" action="{{ $paquete->exists ? route('paquetes.update', $paquete) : route('paquetes.store') }}">
                @csrf
                @if ($paquete->exists) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $paquete->nombre) }}" class="form-control @error('nombre') is-invalid @enderror">
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $paquete->descripcion) }}</textarea>
                        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Precio (L.)</label>
                        <input type="number" step="0.01" min="0" name="precio" value="{{ old('precio', $paquete->precio) }}" class="form-control @error('precio') is-invalid @enderror">
                        @error('precio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Duración (horas)</label>
                        <input type="number" min="1" name="duracion" value="{{ old('duracion', $paquete->duracion) }}" class="form-control @error('duracion') is-invalid @enderror">
                        @error('duracion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Para cuántas personas</label>
                        <input type="number" min="1" name="capacidad_personas" value="{{ old('capacidad_personas', $paquete->capacidad_personas ?? 50) }}" class="form-control @error('capacidad_personas') is-invalid @enderror">
                        @error('capacidad_personas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select @error('estado') is-invalid @enderror">
                            <option value="activo" @selected(old('estado', $paquete->estado) === 'activo')>Activo</option>
                            <option value="inactivo" @selected(old('estado', $paquete->estado) === 'inactivo')>Inactivo</option>
                        </select>
                        @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Servicios incluidos</label>
                        <div class="row row-cols-1 row-cols-md-2 g-2">
                            @foreach ($servicios as $servicio)
                                <div class="col">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="servicios[]" value="{{ $servicio->id }}" id="s{{ $servicio->id }}"
                                               @checked(in_array($servicio->id, old('servicios', $elegidos)))>
                                        <label class="form-check-label" for="s{{ $servicio->id }}">{{ $servicio->nombre }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @error('servicios') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-acento"><i class="bi bi-check-lg"></i> Guardar</button>
                    <a href="{{ route('paquetes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection