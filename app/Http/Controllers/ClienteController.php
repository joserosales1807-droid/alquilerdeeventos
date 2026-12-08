<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $clientes = Cliente::withCount('reservas')
            ->when($request->q, fn ($query, $buscar) => $query->where(
                fn ($w) => $w->where('nombre', 'like', "%{$buscar}%")->orWhere('identidad', 'like', "%{$buscar}%")
            ))
            ->when($request->estado, fn ($query, $estado) => $query->where('estado', $estado))
            ->orderBy('nombre')->paginate(10)->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.form', ['cliente' => new Cliente(['estado' => 'activo'])]);
    }

    public function store(Request $request)
    {
        Cliente::create($this->validar($request));

        return redirect()->route('clientes.index')->with('success', 'Cliente registrado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        $cliente->load('reservas.paquete');

        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.form', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $cliente->update($this->validar($request, $cliente));

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        try {
            $cliente->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'No se puede eliminar: el cliente tiene reservas registradas.');
        }

        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado.');
    }

    private function validar(Request $request, ?Cliente $cliente = null): array
    {
        return $request->validate([
            'nombre'    => 'required|string|max:150',
            'identidad' => ['required', 'string', 'max:20', Rule::unique('clientes', 'identidad')->ignore($cliente?->id)],
            'telefono'  => 'required|string|max:20',
            'correo'    => ['required', 'email', 'max:150', Rule::unique('clientes', 'correo')->ignore($cliente?->id)],
            'direccion' => 'required|string|max:500',
            'estado'    => 'required|in:activo,inactivo',
        ]);
    }
}