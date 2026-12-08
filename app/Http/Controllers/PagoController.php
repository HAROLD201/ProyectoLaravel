<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Pago::with(['proyecto.cliente']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->whereHas('proyecto', function ($query) use ($buscar) {
                $query->where('nombre', 'like', "%{$buscar}%")
                    ->orWhereHas('cliente', function ($cliente) use ($buscar) {
                        $cliente->where('nombre', 'like', "%{$buscar}%");
                    });
            });
        }

        if ($request->filled('estado')) {
            $consulta->where('estado', $request->estado);
        }

        if ($request->filled('metodo_pago')) {
            $consulta->where('metodo_pago', $request->metodo_pago);
        }

        $pagos = $consulta->orderByDesc('fecha_pago')
            ->paginate(10)
            ->withQueryString();

        return view('pagos.index', compact('pagos'));
    }

    public function create()
    {
        $proyectos = Proyecto::with(['cliente', 'pagos'])
            ->whereIn('estado', ['pendiente', 'en_proceso', 'completado'])
            ->orderBy('nombre')
            ->get()
            ->filter(fn ($proyecto) => $proyecto->saldo_pendiente > 0);

        return view('pagos.create', compact('proyectos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'proyecto_id' => ['required', 'exists:proyectos,id'],
            'monto' => ['required', 'numeric', 'gt:0'],
            'fecha_pago' => ['required', 'date'],
            'metodo_pago' => ['required', 'string', 'max:50'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($datos) {
            $proyecto = Proyecto::whereKey($datos['proyecto_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $totalPagado = $proyecto->pagos()
                ->where('estado', 'completado')
                ->sum('monto');

            $saldo = (float) $proyecto->presupuesto - (float) $totalPagado;

            if ((float) $datos['monto'] > $saldo) {
                throw ValidationException::withMessages([
                    'monto' => 'El pago supera el saldo pendiente del proyecto. Saldo disponible: L ' . number_format(max(0, $saldo), 2),
                ]);
            }

            Pago::create([
                ...$datos,
                'estado' => 'completado',
            ]);
        });

        return redirect()->route('pagos.index')
            ->with('success', 'Pago registrado correctamente.');
    }

    public function show(Pago $pago)
    {
        $pago->load('proyecto.cliente');

        return view('pagos.show', compact('pago'));
    }

    public function edit(Pago $pago)
    {
        $proyectos = Proyecto::with(['cliente', 'pagos'])
            ->where('id', $pago->proyecto_id)
            ->orWhereIn('estado', ['pendiente', 'en_proceso', 'completado'])
            ->orderBy('nombre')
            ->get();

        return view('pagos.edit', compact('pago', 'proyectos'));
    }

    public function update(Request $request, Pago $pago)
    {
        $datos = $request->validate([
            'proyecto_id' => ['required', 'exists:proyectos,id'],
            'monto' => ['required', 'numeric', 'gt:0'],
            'fecha_pago' => ['required', 'date'],
            'metodo_pago' => ['required', 'string', 'max:50'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
            'estado' => ['required', Rule::in(['completado', 'anulado'])],
        ]);

        DB::transaction(function () use ($datos, $pago) {
            $proyecto = Proyecto::whereKey($datos['proyecto_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $totalOtrosPagos = $proyecto->pagos()
                ->where('estado', 'completado')
                ->where('id', '!=', $pago->id)
                ->sum('monto');

            if ($datos['estado'] === 'completado') {
                $saldo = (float) $proyecto->presupuesto - (float) $totalOtrosPagos;

                if ((float) $datos['monto'] > $saldo) {
                    throw ValidationException::withMessages([
                        'monto' => 'El pago supera el saldo pendiente. Saldo disponible: L ' . number_format(max(0, $saldo), 2),
                    ]);
                }
            }

            $pago->update($datos);
        });

        return redirect()->route('pagos.index')
            ->with('success', 'Pago actualizado correctamente.');
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();

        return redirect()->route('pagos.index')
            ->with('success', 'Pago eliminado correctamente.');
    }
}
