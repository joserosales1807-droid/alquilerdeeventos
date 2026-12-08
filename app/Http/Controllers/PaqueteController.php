<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class PaqueteController extends Controller
{
    public function index(Request $request)
    {
        $paquetes = Paquete::with('servicios')
            ->when($request->q, fn ($query, $buscar) => $query->where('nombre', 'like', "%{$buscar}%"))
            ->orderBy('nombre')->paginate(10)->withQueryString();

        return view('paquetes.index', compact('paquetes'));
    }

    public function create()
    {
        return view('paquetes.form', [
            'paquete'   => new Paquete(['estado' => 'activo']),
            'servicios' => Servicio::where('estado', 'activo')->orderBy('nombre')->get(),
            'elegidos'  => [],
        ]);
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);
        $paquete = Paquete::create(Arr::except($datos, 'servicios'));
        $paquete->servicios()->sync($datos['servicios']);

        return redirect()->route('paquetes.index')->with('success', 'Paquete registrado correctamente.');
    }

    public function edit(Paquete $paquete)
    {
        return view('paquetes.form', [
            'paquete'   => $paquete,
            'servicios' => Servicio::where('estado', 'activo')->orderBy('nombre')->get(),
            'elegidos'  => $paquete->servicios()->pluck('servicios.id')->all(),
        ]);
    }

    public function update(Request $request, Paquete $paquete)
    {
        $datos = $this->validar($request);
        $paquete->update(Arr::except($datos, 'servicios'));
        $paquete->servicios()->sync($datos['servicios']);

        return redirect()->route('paquetes.index')->with('success', 'Paquete actualizado correctamente.');
    }

    public function destroy(Paquete $paquete)
    {
        $paquete->delete();

        return redirect()->route('paquetes.index')->with('success', 'Paquete eliminado.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre'             => 'required|string|max:120',
            'descripcion'        => 'required|string|max:1000',
            'precio'             => 'required|numeric|min:0',
            'duracion'           => 'required|integer|min:1',
            'capacidad_personas' => 'required|integer|min:1',
            'estado'             => 'required|in:activo,inactivo',
            'servicios'          => 'required|array|min:1',
            'servicios.*'        => 'exists:servicios,id',
        ]);
    }
}