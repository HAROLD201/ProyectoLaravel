<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        $equipos = Equipo::query()
            ->when($request->buscar, function ($query, $buscar) {
                $query->where('nombre', 'like', "%{$buscar}%");
            })
            ->when($request->categoria, function ($query, $categoria) {
                $query->where('categoria', $categoria);
            })
            ->when($request->estado, function ($query, $estado) {
                $query->where('estado', $estado);
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $categorias = Equipo::select('categoria')
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria');

        return view('equipos.index', compact('equipos', 'categorias'));
    }

    public function create()
    {
        return view('equipos.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'categoria' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string'],
            'cantidad_total' => ['required', 'integer', 'min:0'],
            'cantidad_disponible' => ['required', 'integer', 'min:0', 'lte:cantidad_total'],
            'precio_alquiler' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', Rule::in(['Activo', 'Inactivo'])],
        ]);

        Equipo::create($datos);

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo registrado correctamente.');
    }

    public function show(Equipo $equipo)
    {
        return view('equipos.show', compact('equipo'));
    }

    public function edit(Equipo $equipo)
    {
        return view('equipos.edit', compact('equipo'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'categoria' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string'],
            'cantidad_total' => ['required', 'integer', 'min:0'],
            'cantidad_disponible' => ['required', 'integer', 'min:0', 'lte:cantidad_total'],
            'precio_alquiler' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', Rule::in(['Activo', 'Inactivo'])],
        ]);

        $equipo->update($datos);

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        $equipo->delete();

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }
}
