<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Paquete;
use App\Models\Proyecto;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProyectoController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Proyecto::with(['cliente', 'paquete', 'servicios']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($query) use ($buscar) {
                $query->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('ubicacion', 'like', "%{$buscar}%")
                    ->orWhereHas('cliente', function ($cliente) use ($buscar) {
                        $cliente->where('nombre', 'like', "%{$buscar}%");
                    });
            });
        }

        if ($request->filled('estado')) {
            $consulta->where('estado', $request->estado);
        }

        $proyectos = $consulta->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('proyectos.index', compact('proyectos'));
    }

    public function create()
    {
        $clientes = Cliente::where('estado', 'activo')->orderBy('nombre')->get();
        $paquetes = Paquete::where('estado', 'activo')->orderBy('nombre')->get();
        $servicios = Servicio::where('estado', 'activo')->orderBy('nombre')->get();

        return view('proyectos.create', compact('clientes', 'paquetes', 'servicios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cliente_id' => ['required', Rule::exists('clientes', 'id')->where('estado', 'activo')],
            'paquete_id' => ['nullable', Rule::exists('paquetes', 'id')->where('estado', 'activo')],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'fecha_realizacion' => ['nullable', 'date'],
            'ubicacion' => ['required', 'string', 'max:255'],
            'area' => ['nullable', 'numeric', 'min:0'],
            'presupuesto' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', Rule::in(['pendiente', 'en_proceso', 'completado', 'cancelado'])],
            'imagen' => ['nullable', 'image', 'max:5120'],
            'servicios' => ['required', 'array', 'min:1'],
            'servicios.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('servicios', 'id')->where('estado', 'activo'),
            ],
        ]);

        $imagen = null;

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen')->store('proyectos', 'public');
        }

        $datos['imagen'] = $imagen;
        $datos['fecha_realizacion'] = $datos['fecha_realizacion'] ?? $datos['fecha_inicio'];

        $proyecto = DB::transaction(function () use ($datos) {
            $proyecto = Proyecto::create(
                collect($datos)->except('servicios')->all()
            );

            $proyecto->servicios()->sync($datos['servicios']);

            return $proyecto;
        });

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto registrado correctamente.');
    }

    public function show(Proyecto $proyecto)
    {
        $proyecto->load(['cliente', 'paquete', 'servicios']);

        return view('proyectos.show', compact('proyecto'));
    }

    public function edit(Proyecto $proyecto)
    {
        $proyecto->load('servicios');

        $clientes = Cliente::where('estado', 'activo')
            ->orWhere('id', $proyecto->cliente_id)
            ->orderBy('nombre')
            ->get();

        $paquetes = Paquete::where('estado', 'activo')
            ->when($proyecto->paquete_id, function ($query) use ($proyecto) {
                $query->orWhere('id', $proyecto->paquete_id);
            })
            ->orderBy('nombre')
            ->get();

        $servicios = Servicio::where('estado', 'activo')
            ->orWhereIn('id', $proyecto->servicios->pluck('id'))
            ->orderBy('nombre')
            ->get();

        return view('proyectos.edit', compact('proyecto', 'clientes', 'paquetes', 'servicios'));
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        $datos = $request->validate([
            'cliente_id' => ['required', Rule::exists('clientes', 'id')->where('estado', 'activo')],
            'paquete_id' => ['nullable', Rule::exists('paquetes', 'id')->where('estado', 'activo')],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'fecha_realizacion' => ['nullable', 'date'],
            'ubicacion' => ['required', 'string', 'max:255'],
            'area' => ['nullable', 'numeric', 'min:0'],
            'presupuesto' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', Rule::in(['pendiente', 'en_proceso', 'completado', 'cancelado'])],
            'imagen' => ['nullable', 'image', 'max:5120'],
            'servicios' => ['required', 'array', 'min:1'],
            'servicios.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('servicios', 'id')->where('estado', 'activo'),
            ],
        ]);

        $imagenAnterior = $proyecto->imagen;

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')->store('proyectos', 'public');
        }

        $datos['fecha_realizacion'] = $datos['fecha_realizacion'] ?? $datos['fecha_inicio'];

        DB::transaction(function () use ($proyecto, $datos) {
            $proyecto->update(
                collect($datos)->except('servicios')->all()
            );

            $proyecto->servicios()->sync($datos['servicios']);
        });

        if ($request->hasFile('imagen') && $imagenAnterior) {
            Storage::disk('public')->delete($imagenAnterior);
        }

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto actualizado correctamente.');
    }

    public function destroy(Proyecto $proyecto)
    {
        $imagen = $proyecto->imagen;

        DB::transaction(function () use ($proyecto) {
            $proyecto->delete();
        });

        if ($imagen) {
            Storage::disk('public')->delete($imagen);
        }

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto eliminado correctamente.');
    }
}
