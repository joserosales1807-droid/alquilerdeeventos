<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Mobiliario;
use App\Models\Pago;
use App\Models\Reserva;
use App\Models\Servicio;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $ingresos = Pago::sum('monto');
        $totalActivas = Reserva::where('estado', '!=', 'cancelada')->sum('total');
        $pagadoActivas = Pago::whereHas('reserva', fn ($q) => $q->where('estado', '!=', 'cancelada'))->sum('monto');

        $stats = [
            'clientes'    => Cliente::count(),
            'reservas'    => Reserva::count(),
            'pendientes'  => Reserva::where('estado', 'pendiente')->count(),
            'confirmadas' => Reserva::where('estado', 'confirmada')->count(),
            'ingresos'    => $ingresos,
            'saldo'       => max(0, $totalActivas - $pagadoActivas),
            'servicios'   => Servicio::where('estado', 'activo')->count(),
            'equipos'     => Mobiliario::where('estado', 'activo')->sum('cantidad_disponible'),
        ];

        $reservasPorMes = Reserva::orderBy('fecha_evento')->get()
            ->groupBy(fn ($r) => substr($r->fecha_evento, 0, 7))->map->count();

        $ingresosPorMes = Pago::orderBy('fecha_pago')->get()
            ->groupBy(fn ($p) => substr($p->fecha_pago, 0, 7))
            ->map(fn ($grupo) => round($grupo->sum('monto'), 2));

        $porEstado = Reserva::select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')->pluck('total', 'estado');

        $topClientes = Cliente::withCount('reservas')->orderByDesc('reservas_count')->take(5)->get();

        $ultimas = Reserva::with('cliente')->orderByDesc('id')->take(5)->get();

        $topServicios = Servicio::select('servicios.nombre', DB::raw('count(reservas.id) as total'))
            ->join('paquete_servicio', 'paquete_servicio.servicio_id', '=', 'servicios.id')
            ->join('reservas', 'reservas.paquete_id', '=', 'paquete_servicio.paquete_id')
            ->groupBy('servicios.id', 'servicios.nombre')
            ->orderByDesc('total')->take(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'reservasPorMes', 'ingresosPorMes', 'porEstado', 'topClientes', 'ultimas', 'topServicios'
        ));
    }
}