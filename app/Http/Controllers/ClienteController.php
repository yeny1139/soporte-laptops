<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $clientes = Cliente::withCount('ordenesServicio')
            ->when($buscar, function ($query, $buscar) {
                $query->where('dni', 'like', "{$buscar}%")
                      ->orWhere('nombres', 'ilike', "%{$buscar}%")
                      ->orWhere('apellidos', 'ilike', "%{$buscar}%");
            })
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'buscar'));
    }

    public function create()
    {
        return view('clientes.create', ['cliente' => new Cliente()]);
    }

    public function store(StoreClienteRequest $request)
    {
        $cliente = Cliente::create($request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('success', 'Cliente registrado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        $ordenes = $cliente->ordenesServicio()
            ->with('tecnico')
            ->latest()
            ->take(5)
            ->get();

        return view('clientes.show', compact('cliente', 'ordenes'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $cliente->update($request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('success', 'Datos del cliente actualizados.');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->ordenesServicio()->exists()) {
            return back()->with('error', 'No se puede eliminar: el cliente tiene órdenes de servicio registradas.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado.');
    }
}