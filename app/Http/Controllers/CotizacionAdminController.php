<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use Illuminate\Http\Request;

class CotizacionAdminController extends Controller
{
    public function index(Request $request)
    {
        $estado = $request->query('estado');

        $cotizaciones = Cotizacion::with(['user', 'items'])
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('cotizaciones.index', compact('cotizaciones'));
    }

    public function show(Cotizacion $cotizacion)
    {
        $cotizacion->load(['user', 'items', 'atendidaPor']);

        return view('cotizaciones.show', compact('cotizacion'));
    }

    public function aprobar(Request $request, Cotizacion $cotizacion)
    {
        return $this->resolver($request, $cotizacion, 'aprobada');
    }

    public function rechazar(Request $request, Cotizacion $cotizacion)
    {
        return $this->resolver($request, $cotizacion, 'rechazada');
    }

    private function resolver(Request $request, Cotizacion $cotizacion, string $estado)
    {
        if ($cotizacion->estado !== 'pendiente') {
            return back()->withErrors(['estado' => 'Esta solicitud ya fue atendida.']);
        }

        $datos = $request->validate([
            'respuesta' => ['nullable', 'string', 'max:1000'],
        ]);

        $cotizacion->update([
            'estado'       => $estado,
            'respuesta'    => $datos['respuesta'] ?? null,
            'atendida_por' => $request->user()->id,
            'atendida_en'  => now(),
        ]);

        return redirect()
            ->route('admin.cotizaciones.show', $cotizacion)
            ->with('success', 'La solicitud fue ' . ($estado === 'aprobada' ? 'aprobada' : 'rechazada') . '.');
    }
}