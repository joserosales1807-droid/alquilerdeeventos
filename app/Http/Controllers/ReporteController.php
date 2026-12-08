<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pago;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $desde = $request->input('desde', now()->startOfYear()->toDateString());
        $hasta = $request->input('hasta', now()->endOfYear()->toDateString());
        $fecha = $request->input('fecha', today()->toDateString());

        $linea = fn ($r) => "#{$r->id} · {$r->cliente->nombre} · {$r->fecha_evento} · ".ucfirst($r->estado).' · L. '.number_format($r->total, 2);

        $consultas = [
            [
                'with()', 'Reservas con los datos del cliente y del paquete',
                Reserva::with(['cliente', 'paquete'])->orderByDesc('id')->take(8)->get()
                    ->map(fn ($r) => $linea($r).' · '.($r->paquete->nombre ?? 'Sin paquete')),
            ],
            [
                'withCount()', 'Clientes con la cantidad de reservas realizadas',
                Cliente::withCount('reservas')->orderByDesc('reservas_count')->get()
                    ->map(fn ($c) => "{$c->nombre}: {$c->reservas_count} reserva(s)"),
            ],
            [
                'whereBetween()', "Reservas entre {$desde} y {$hasta}",
                Reserva::with('cliente')->whereBetween('fecha_evento', [$desde, $hasta])->orderBy('fecha_evento')->get()->map($linea),
            ],
            [
                'whereDate()', "Eventos programados para el {$fecha}",
                Reserva::with('cliente')->whereDate('fecha_evento', $fecha)->get()->map($linea),
            ],
            [
                'whereHas()', 'Clientes que tienen reservas confirmadas',
                Cliente::whereHas('reservas', fn ($q) => $q->where('estado', 'confirmada'))->get()
                    ->map(fn ($c) => "{$c->nombre} ({$c->correo})"),
            ],
            [
                'whereIn()', 'Reservas en estado pendiente o confirmada',
                Reserva::with('cliente')->whereIn('estado', ['pendiente', 'confirmada'])->get()->map($linea),
            ],
            [
                'whereNotIn()', 'Reservas excluyendo canceladas y finalizadas',
                Reserva::with('cliente')->whereNotIn('estado', ['cancelada', 'finalizada'])->get()->map($linea),
            ],
            [
                'orderBy()', 'Reservas ordenadas por monto, de mayor a menor',
                Reserva::with('cliente')->orderBy('total', 'desc')->take(8)->get()->map($linea),
            ],
            [
                'sum()', 'Ingresos por pagos registrados',
                collect(['Total cobrado: L. '.number_format(Pago::sum('monto'), 2)]),
            ],
            [
                'groupBy()', 'Reservas agrupadas por estado',
                Reserva::select('estado', DB::raw('count(*) as total'))->groupBy('estado')->get()
                    ->map(fn ($e) => ucfirst($e->estado).": {$e->total}"),
            ],
        ];

        return view('reportes.index', compact('consultas', 'desde', 'hasta', 'fecha'));
    }
}
