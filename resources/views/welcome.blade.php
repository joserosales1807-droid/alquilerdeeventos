@extends('layouts.publico')

@section('contenido')
    @include('landing.navbar')
    @include('landing.hero')
    @include('landing.servicios')
    @include('landing.paquetes')
    @include('landing.galeria')
    @include('landing.contacto')
    @include('landing.footer')
@endsection