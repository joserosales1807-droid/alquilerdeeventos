@extends('layouts.panel')

@section('titulo', 'Dashboard')

@section('contenido')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="mb-1">Bienvenido, {{ auth()->user()->name }}</h4>
            <p class="text-muted mb-0">
                Iniciaste sesión correctamente. Aquí irán las tarjetas y los gráficos del dashboard.
            </p>
        </div>
    </div>
@endsection