<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Paquete;
use App\Models\Reserva;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $reservas = Reserva::with(['cliente', 'paquete', 'servicio'])->withSum('pagos', 'monto')
            ->when($request->q, fn ($query, $buscar) => $query->whereHas(
                'cliente', fn ($c) => $c->where('nombre', 'like', "%{$buscar}%")->orWhere('identidad', 'like', "%{$buscar}%")
            ))
            ->when($request->estado, fn ($query, $estado) => $query->where('estado', $estado))
            ->when($request->fecha, fn ($query, $fecha) => $query->whereDate('fecha_evento', $fecha))
            ->orderByDesc('fecha_evento')->paginate(10)->withQueryString();

        return view('reservas.index', compact('reservas'));
    }

    public function create(Request $request)
    {
        return view('reservas.form', $this->datosFormulario(new Reserva([
            'estado' => 'pendiente',
            'cliente_id' => $request->cliente,
        ])));
    }

    public function store(Request $request)
    {
        $reserva = Reserva::create($this->validar($request));

        return redirect()->route('reservas.show', $reserva)->with('success', 'Reserva registrada correctamente.');
    }

    public function show(Reserva $reserva)
    {
        $reserva->load(['cliente', 'paquete.servicios', 'servicio', 'pagos']);

        return view('reservas.show', compact('reserva'));
    }

    public function edit(Reserva $reserva)
    {
        return view('reservas.form', $this->datosFormulario($reserva));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $reserva->update($this->validar($request));

        return redirect()->route('reservas.show', $reserva)->with('success', 'Reserva actualizada correctamente.');
    }

    public function cancelar(Reserva $reserva)
    {
        $reserva->update(['estado' => 'cancelada']);

        return back()->with('success', 'La reserva fue cancelada.');
    }

    public function destroy(Reserva $reserva)
    {
        try {
            $reserva->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'No se puede eliminar: la reserva tiene pagos registrados. Cancélala en su lugar.');
        }

        return redirect()->route('reservas.index')->with('success', 'Reserva eliminada.');
    }

    private function datosFormulario(Reserva $reserva): array
    {
        return [
            'reserva'  => $reserva,
            'clientes' => Cliente::where('estado', 'activo')->orderBy('nombre')->get(),
            'paquetes' => Paquete::where('estado', 'activo')->orderBy('nombre')->get(),
        ];
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'cliente_id'         => 'required|exists:clientes,id',
            'paquete_id'         => 'nullable|exists:paquetes,id',
            'fecha_evento'       => 'required|date',
            'hora_inicio'        => 'required|date_format:H:i',
            'hora_finalizacion'  => 'required|date_format:H:i|after:hora_inicio',
            'lugar_evento'       => 'required|string|max:200',
            'cantidad_invitados' => 'required|integer|min:1',
            'total'              => 'required|numeric|min:0',
            'estado'             => 'required|in:pendiente,confirmada,cancelada,finalizada',
        ]);
    }
}