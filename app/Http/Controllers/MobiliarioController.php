<?php

namespace App\Http\Controllers;

use App\Models\Mobiliario;
use Illuminate\Http\Request;

class MobiliarioController extends Controller
{
    public function index(Request $request)
    {
        $mobiliarios = Mobiliario::query()
            ->when($request->q, fn ($query, $buscar) => $query->where('nombre', 'like', "%{$buscar}%"))
            ->when($request->categoria, fn ($query, $categoria) => $query->where('categoria', $categoria))
            ->orderBy('nombre')->paginate(10)->withQueryString();

        $categorias = Mobiliario::select('categoria')->distinct()->orderBy('categoria')->pluck('categoria');

        return view('mobiliarios.index', compact('mobiliarios', 'categorias'));
    }

    public function create()
    {
        return view('mobiliarios.form', ['mobiliario' => new Mobiliario(['estado' => 'activo'])]);
    }

    public function store(Request $request)
    {
        Mobiliario::create($this->validar($request));

        return redirect()->route('mobiliarios.index')->with('success', 'Equipo registrado correctamente.');
    }

    public function edit(Mobiliario $mobiliario)
    {
        return view('mobiliarios.form', compact('mobiliario'));
    }

    public function update(Request $request, Mobiliario $mobiliario)
    {
        $mobiliario->update($this->validar($request));

        return redirect()->route('mobiliarios.index')->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Mobiliario $mobiliario)
    {
        $mobiliario->delete();

        return redirect()->route('mobiliarios.index')->with('success', 'Equipo eliminado.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre'              => 'required|string|max:120',
            'categoria'           => 'required|string|max:80',
            'descripcion'         => 'nullable|string|max:1000',
            'cantidad_total'      => 'required|integer|min:0',
            'cantidad_disponible' => 'required|integer|min:0|lte:cantidad_total',
            'precio_alquiler'     => 'required|numeric|min:0',
            'estado'              => 'required|in:activo,inactivo',
        ]);
    }
}