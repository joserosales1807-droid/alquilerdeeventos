@php $usuario = auth()->user(); @endphp

<nav class="nav flex-column">
    @if ($usuario->esAdmin())
        <a class="nav-link {{ request()->is('admin') ? 'active' : '' }}" href="{{ url('/admin') }}"><i class="bi bi-bar-chart-line me-2"></i>Reportes y estadísticas</a>
        <a class="nav-link {{ request()->is('reportes*') ? 'active' : '' }}" href="{{ url('/reportes') }}"><i class="bi bi-journal-text me-2"></i>Consultas Eloquent</a>
        <a class="nav-link {{ request()->is('clientes*') ? 'active' : '' }}" href="{{ url('/clientes') }}"><i class="bi bi-people me-2"></i>Clientes</a>
        <a class="nav-link {{ request()->is('servicios*') ? 'active' : '' }}" href="{{ url('/servicios') }}"><i class="bi bi-briefcase me-2"></i>Servicios</a>
        <a class="nav-link {{ request()->is('paquetes*') ? 'active' : '' }}" href="{{ url('/paquetes') }}"><i class="bi bi-gift me-2"></i>Paquetes</a>
        <a class="nav-link {{ request()->is('mobiliarios*') ? 'active' : '' }}" href="{{ url('/mobiliarios') }}"><i class="bi bi-box-seam me-2"></i>Mobiliario y equipos</a>
        <a class="nav-link {{ request()->is('reservas*') ? 'active' : '' }}" href="{{ url('/reservas') }}"><i class="bi bi-calendar-event me-2"></i>Reservas y eventos</a>
        <a class="nav-link {{ request()->is('pagos*') ? 'active' : '' }}" href="{{ url('/pagos') }}"><i class="bi bi-cash-coin me-2"></i>Pagos</a>
        <a class="nav-link {{ request()->is('usuarios*') ? 'active' : '' }}" href="{{ url('/usuarios') }}"><i class="bi bi-person-gear me-2"></i>Empleados y administradores</a>
    @elseif ($usuario->esEmpleado())
        <a class="nav-link {{ request()->is('empleado') ? 'active' : '' }}" href="{{ url('/empleado') }}"><i class="bi bi-speedometer2 me-2"></i>Mi panel</a>
        <a class="nav-link {{ request()->is('clientes*') ? 'active' : '' }}" href="{{ url('/clientes') }}"><i class="bi bi-people me-2"></i>Clientes</a>
        <a class="nav-link {{ request()->is('reservas*') ? 'active' : '' }}" href="{{ url('/reservas') }}"><i class="bi bi-calendar-event me-2"></i>Reservas y eventos</a>
        <a class="nav-link {{ request()->is('pagos*') ? 'active' : '' }}" href="{{ url('/pagos') }}"><i class="bi bi-cash-coin me-2"></i>Pagos</a>
        <a class="nav-link {{ request()->is('servicios*') ? 'active' : '' }}" href="{{ url('/servicios') }}"><i class="bi bi-briefcase me-2"></i>Servicios (consulta)</a>
        <a class="nav-link {{ request()->is('paquetes*') ? 'active' : '' }}" href="{{ url('/paquetes') }}"><i class="bi bi-gift me-2"></i>Paquetes (consulta)</a>
        <a class="nav-link {{ request()->is('mobiliarios*') ? 'active' : '' }}" href="{{ url('/mobiliarios') }}"><i class="bi bi-box-seam me-2"></i>Equipos (consulta)</a>
    @else
        <a class="nav-link {{ request()->is('mi-cuenta') ? 'active' : '' }}" href="{{ url('/mi-cuenta') }}"><i class="bi bi-calendar-event me-2"></i>Mis reservas</a>
        <a class="nav-link {{ request()->is('mi-cuenta/reservar') ? 'active' : '' }}" href="{{ url('/mi-cuenta/reservar') }}"><i class="bi bi-plus-circle me-2"></i>Nueva reserva</a>
    @endif

    <a class="nav-link" href="{{ url('/') }}"><i class="bi bi-globe me-2"></i>Ver sitio público</a>
</nav>