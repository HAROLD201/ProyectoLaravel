<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaqueteController extends Controller
{
    public function index(Request $request)
    {
        $paquetes = Paquete::with('servicios')
            ->when($request->buscar, function ($query, $buscar) {
                $query->where('nombre', 'like', "%{$buscar}%");
            })
            ->when($request->estado, function ($query, $estado) {
                $query->where('estado', $estado);
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('paquetes.index', compact('paquetes'));
    }

    public function create()
    {
        $servicios = Servicio::where('estado', 'activo')
            ->orderBy('nombre')
            ->get();

        return view('paquetes.create', compact('servicios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'estado' => ['required', Rule::in(['activo', 'inactivo'])],
            'servicios' => 'required|array|min:1',
            'servicios.*' => 'required|exists:servicios,id',
        ]);

        $imagen = null;

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen')->store('paquetes', 'public');
        }

        $paquete = Paquete::create([
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'] ?? null,
            'precio' => $datos['precio'],
            'imagen' => $imagen,
            'estado' => $datos['estado'],
        ]);

        $paquete->servicios()->sync($datos['servicios']);

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete registrado correctamente.');
    }

    public function show(Paquete $paquete)
    {
        $paquete->load('servicios');

        return view('paquetes.show', compact('paquete'));
    }

    public function edit(Paquete $paquete)
    {
        $paquete->load('servicios');

        $servicios = Servicio::orderBy('nombre')->get();

        return view('paquetes.edit', compact('paquete', 'servicios'));
    }

    public function update(Request $request, Paquete $paquete)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'estado' => ['required', Rule::in(['activo', 'inactivo'])],
            'servicios' => 'required|array|min:1',
            'servicios.*' => 'required|exists:servicios,id',
        ]);

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')
                ->store('paquetes', 'public');
        }

        $paquete->update([
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'] ?? null,
            'precio' => $datos['precio'],
            'imagen' => $datos['imagen'] ?? $paquete->imagen,
            'estado' => $datos['estado'],
        ]);

        $paquete->servicios()->sync($datos['servicios']);

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete actualizado correctamente.');
    }

    public function destroy(Paquete $paquete)
    {
        $paquete->delete();

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete eliminado correctamente.');
    }
}
