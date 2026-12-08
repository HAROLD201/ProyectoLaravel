<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\Paquete;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CotizacionController extends Controller
{
    public function store(Request $request)
    {
        $datos = $request->validate([
            'servicios' => ['nullable', 'array'],
            'servicios.*' => ['required', 'integer', 'min:0', 'max:50'],
            'paquetes' => ['nullable', 'array'],
            'paquetes.*' => ['required', 'integer', 'min:0', 'max:50'],
            'mensaje' => ['nullable', 'string', 'max:1000'],
        ]);

        $servicios = collect($datos['servicios'] ?? [])
            ->filter(fn ($cantidad) => (int) $cantidad > 0);

        $paquetes = collect($datos['paquetes'] ?? [])
            ->filter(fn ($cantidad) => (int) $cantidad > 0);

        if ($servicios->isEmpty() && $paquetes->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Selecciona al menos un servicio o paquete.',
            ]);
        }

        $listaServicios = Servicio::where('estado', 'activo')
            ->whereIn('id', $servicios->keys())
            ->get();

        $listaPaquetes = Paquete::where('estado', 'activo')
            ->whereIn('id', $paquetes->keys())
            ->get();

        if (
            $listaServicios->count() !== $servicios->count() ||
            $listaPaquetes->count() !== $paquetes->count()
        ) {
            throw ValidationException::withMessages([
                'items' => 'Uno o más servicios o paquetes seleccionados no están disponibles.',
            ]);
        }

        DB::transaction(function () use ($request, $datos, $servicios, $paquetes, $listaServicios, $listaPaquetes) {
            $cotizacion = Cotizacion::create([
                'user_id' => $request->user()->id,
                'mensaje' => $datos['mensaje'] ?? null,
            ]);

            foreach ($listaServicios as $servicio) {
                $cotizacion->items()->create([
                    'servicio_id' => $servicio->id,
                    'descripcion' => $servicio->nombre,
                    'cantidad' => (int) $servicios[$servicio->id],
                    'precio_unitario' => $servicio->precio,
                ]);
            }

            foreach ($listaPaquetes as $paquete) {
                $cotizacion->items()->create([
                    'paquete_id' => $paquete->id,
                    'descripcion' => $paquete->nombre,
                    'cantidad' => (int) $paquetes[$paquete->id],
                    'precio_unitario' => $paquete->precio,
                ]);
            }
        });

        return redirect(route('landing') . '#contacto')
            ->with('exito', 'Tu solicitud de cotización fue enviada. Pronto te responderemos.');
    }
}