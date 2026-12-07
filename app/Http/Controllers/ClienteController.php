<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Cliente::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($query) use ($buscar) {
                $query->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('identidad', 'like', "%{$buscar}%")
                    ->orWhere('nombre_empresa', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('tipo_cliente')) {
            $consulta->where('tipo_cliente', $request->tipo_cliente);
        }

        if ($request->filled('estado')) {
            $consulta->where('estado', $request->estado);
        }

        $clientes = $consulta->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'tipo_cliente' => ['required', Rule::in(['Persona', 'Empresa'])],
            'identidad' => 'nullable|string|max:20|unique:clientes,identidad',
            'email' => 'nullable|email|max:150',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'nombre_empresa' => 'nullable|required_if:tipo_cliente,Empresa|string|max:150',
            'estado' => ['required', Rule::in(['Activo', 'Inactivo'])],
        ], [
            'nombre.required' => 'El nombre del cliente es obligatorio.',
            'tipo_cliente.required' => 'Selecciona el tipo de cliente.',
            'tipo_cliente.in' => 'El tipo de cliente seleccionado no es válido.',
            'identidad.unique' => 'Esta identidad ya está registrada.',
            'email.email' => 'Introduce un correo electrónico válido.',
            'nombre_empresa.required_if' => 'El nombre de la empresa es obligatorio.',
            'estado.required' => 'Selecciona el estado del cliente.',
        ]);

        if ($validated['tipo_cliente'] === 'Persona') {
            $validated['nombre_empresa'] = null;
        }

        Cliente::create($validated);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente registrado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'tipo_cliente' => ['required', Rule::in(['Persona', 'Empresa'])],
            'identidad' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('clientes', 'identidad')->ignore($cliente->id),
            ],
            'email' => 'nullable|email|max:150',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'nombre_empresa' => 'nullable|required_if:tipo_cliente,Empresa|string|max:150',
            'estado' => ['required', Rule::in(['Activo', 'Inactivo'])],
        ], [
            'nombre.required' => 'El nombre del cliente es obligatorio.',
            'tipo_cliente.required' => 'Selecciona el tipo de cliente.',
            'tipo_cliente.in' => 'El tipo de cliente seleccionado no es válido.',
            'identidad.unique' => 'Esta identidad ya está registrada.',
            'email.email' => 'Introduce un correo electrónico válido.',
            'nombre_empresa.required_if' => 'El nombre de la empresa es obligatorio.',
            'estado.required' => 'Selecciona el estado del cliente.',
        ]);

        if ($validated['tipo_cliente'] === 'Persona') {
            $validated['nombre_empresa'] = null;
        }

        $cliente->update($validated);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}
