<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index(Request $request)
    {
        $servicios = Servicio::query()
            ->when($request->q, fn ($query, $buscar) => $query->where('nombre', 'like', "%{$buscar}%"))
            ->when($request->estado, fn ($query, $estado) => $query->where('estado', $estado))
            ->orderBy('nombre')->paginate(10)->withQueryString();

        return view('servicios.index', compact('servicios'));
    }

    public function create()
    {
        return view('servicios.form', ['servicio' => new Servicio(['estado' => 'activo'])]);
    }

    public function store(Request $request)
    {
        Servicio::create($this->validar($request));

        return redirect()->route('servicios.index')->with('success', 'Servicio registrado correctamente.');
    }

    public function edit(Servicio $servicio)
    {
        return view('servicios.form', compact('servicio'));
    }

    public function update(Request $request, Servicio $servicio)
    {
        $servicio->update($this->validar($request));

        return redirect()->route('servicios.index')->with('success', 'Servicio actualizado correctamente.');
    }

    public function destroy(Servicio $servicio)
    {
        $servicio->delete();

        return redirect()->route('servicios.index')->with('success', 'Servicio eliminado.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre'             => 'required|string|max:120',
            'descripcion'        => 'required|string|max:1000',
            'incluye'            => 'nullable|string|max:1500',
            'precio_base'        => 'required|numeric|min:0',
            'duracion_estimada'  => 'required|integer|min:1',
            'capacidad_personas' => 'required|integer|min:1',
            'estado'             => 'required|in:activo,inactivo',
        ]);
    }
}