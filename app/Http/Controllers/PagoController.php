<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Reserva;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $pagos = Pago::with('reserva.cliente')
            ->when($request->reserva, fn ($query, $id) => $query->where('reserva_id', $id))
            ->orderByDesc('fecha_pago')->orderByDesc('id')->paginate(10)->withQueryString();

        return view('pagos.index', compact('pagos'));
    }

    public function create(Request $request)
    {
        return view('pagos.form', $this->datosFormulario(new Pago([
            'reserva_id' => $request->reserva,
            'fecha_pago' => today()->toDateString(),
        ])));
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        if ($error = $this->errorDeSaldo($datos)) {
            return back()->withInput()->withErrors(['monto' => $error]);
        }

        Pago::create($datos);

        return redirect()->route('reservas.show', $datos['reserva_id'])->with('success', 'Pago registrado correctamente.');
    }

    public function edit(Pago $pago)
    {
        return view('pagos.form', $this->datosFormulario($pago));
    }

    public function update(Request $request, Pago $pago)
    {
        $datos = $this->validar($request);

        if ($error = $this->errorDeSaldo($datos, $pago)) {
            return back()->withInput()->withErrors(['monto' => $error]);
        }

        $pago->update($datos);

        return redirect()->route('pagos.index')->with('success', 'Pago actualizado correctamente.');
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();

        return redirect()->route('pagos.index')->with('success', 'Pago eliminado.');
    }

    private function datosFormulario(Pago $pago): array
    {
        $reservas = Reserva::with('cliente')->withSum('pagos', 'monto')
            ->where(fn ($q) => $q->where('estado', '!=', 'cancelada')->orWhere('id', $pago->reserva_id))
            ->orderByDesc('fecha_evento')->get();

        return compact('pago', 'reservas');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'reserva_id'  => 'required|exists:reservas,id',
            'fecha_pago'  => 'required|date',
            'monto'       => 'required|numeric|min:0.01',
            'metodo_pago' => 'required|string|max:50',
            'referencia'  => 'nullable|string|max:100',
            'observacion' => 'nullable|string|max:1000',
        ]);
    }

    private function errorDeSaldo(array $datos, ?Pago $pago = null): ?string
    {
        $reserva = Reserva::findOrFail($datos['reserva_id']);
        $pagado = $reserva->totalPagado();

        if ($pago && $pago->reserva_id === $reserva->id) {
            $pagado -= (float) $pago->monto;
        }

        $saldo = round((float) $reserva->total - $pagado, 2);

        if ((float) $datos['monto'] > $saldo) {
            return 'El monto (L. '.number_format($datos['monto'], 2).') supera el saldo pendiente de la reserva (L. '.number_format($saldo, 2).').';
        }

        return null;
    }
}