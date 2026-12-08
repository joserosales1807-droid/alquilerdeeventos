<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Paquete;
use App\Models\Reserva;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClienteReservaController extends Controller
{
    public function create(Request $request)
    {
        return view('cliente.reservar', [
            'servicios' => Servicio::where('estado', 'activo')->orderBy('nombre')->get(),
            'paquetes'  => Paquete::where('estado', 'activo')->orderBy('nombre')->get(),
            'cliente'   => $this->clienteActual(),
            'item'      => $request->query('item'),
        ]);
    }

    public function store(Request $request)
    {
        $cliente = $this->clienteActual();

        if ($cliente && $cliente->estado !== 'activo') {
            return redirect()->route('cliente.inicio')
                ->with('error', 'Tu cuenta de cliente está inactiva. Comunícate con nosotros para reactivarla.');
        }

        $reglas = [
            'item'               => ['required', 'regex:/^[ps]-\d+$/'],
            'fecha_evento'       => 'required|date|after_or_equal:today',
            'hora_inicio'        => 'required|date_format:H:i',
            'hora_finalizacion'  => 'required|date_format:H:i|after:hora_inicio',
            'lugar_evento'       => 'required|string|max:200',
            'cantidad_invitados' => 'required|integer|min:1',
        ];

        // Si todavía no existe su ficha de cliente, se le piden los datos para crearla
        if (! $cliente) {
            $reglas += [
                'identidad' => 'required|string|max:20|unique:clientes,identidad',
                'telefono'  => 'required|string|max:20',
                'direccion' => 'required|string|max:500',
            ];
        }

        $datos = $request->validate($reglas);

        // item = "p-3" (paquete 3) o "s-2" (servicio 2)
        $id = (int) substr($datos['item'], 2);
        $paquete = $servicio = null;

        if (str_starts_with($datos['item'], 'p-')) {
            $paquete = Paquete::where('estado', 'activo')->find($id);
            $precio = $paquete?->precio;
            $capacidad = $paquete?->capacidad_personas;
        } else {
            $servicio = Servicio::where('estado', 'activo')->find($id);
            $precio = $servicio?->precio_base;
            $capacidad = $servicio?->capacidad_personas;
        }

        if (! $paquete && ! $servicio) {
            return back()->withInput()->withErrors(['item' => 'El servicio o paquete elegido ya no está disponible.']);
        }

        if ($datos['cantidad_invitados'] > $capacidad) {
            return back()->withInput()->withErrors([
                'cantidad_invitados' => "Lo elegido cubre hasta {$capacidad} personas. Para más invitados solicita una cotización.",
            ]);
        }

        DB::transaction(function () use ($request, $datos, $cliente, $paquete, $servicio, $precio) {
            $cliente ??= Cliente::create([
                'nombre'    => Str::limit($request->user()->name, 150, ''),
                'identidad' => $datos['identidad'],
                'telefono'  => $datos['telefono'],
                'correo'    => $request->user()->email,
                'direccion' => $datos['direccion'],
                'estado'    => 'activo',
            ]);

            Reserva::create([
                'cliente_id'         => $cliente->id,
                'paquete_id'         => $paquete?->id,
                'servicio_id'        => $servicio?->id,
                'fecha_evento'       => $datos['fecha_evento'],
                'hora_inicio'        => $datos['hora_inicio'],
                'hora_finalizacion'  => $datos['hora_finalizacion'],
                'lugar_evento'       => $datos['lugar_evento'],
                'cantidad_invitados' => $datos['cantidad_invitados'],
                'total'              => $precio,
                'estado'             => 'pendiente',
            ]);
        });

        return redirect()->route('cliente.inicio')
            ->with('success', 'Tu reserva fue enviada y quedó pendiente de confirmación. Pronto nos pondremos en contacto contigo.');
    }

    private function clienteActual(): ?Cliente
    {
        return Cliente::where('correo', auth()->user()->email)->first();
    }
}