<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\Paquete;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CotizacionController extends Controller
{
    public function store(Request $request)
    {
        $datos = $request->validate([
            'servicios'   => ['nullable', 'array'],
            'servicios.*' => ['nullable', 'integer', 'min:0', 'max:50'],
            'paquetes'    => ['nullable', 'array'],
            'paquetes.*'  => ['nullable', 'integer', 'min:0', 'max:50'],
            'mensaje'     => ['nullable', 'string', 'max:1000'],
        ]);

        $servicios = collect($datos['servicios'] ?? [])->filter(fn ($c) => (int) $c > 0);
        $paquetes  = collect($datos['paquetes'] ?? [])->filter(fn ($c) => (int) $c > 0);

        if ($servicios->isEmpty() && $paquetes->isEmpty()) {
            return redirect(route('landing') . '#contacto')
                ->withErrors(['items' => 'Selecciona al menos un servicio o paquete.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $datos, $servicios, $paquetes) {
            $cotizacion = Cotizacion::create([
                'user_id' => $request->user()->id,
                'mensaje' => $datos['mensaje'] ?? null,
            ]);

            $listaServicios = Servicio::where('estado', 'activo')
                ->whereIn('id', $servicios->keys())
                ->get();

            foreach ($listaServicios as $servicio) {
                $cotizacion->items()->create([
                    'servicio_id'     => $servicio->id,
                    'descripcion'     => $servicio->nombre,
                    'cantidad'        => (int) $servicios[$servicio->id],
                    'precio_unitario' => $servicio->precio,
                ]);
            }

            $listaPaquetes = Paquete::where('estado', 'activo')
                ->whereIn('id', $paquetes->keys())
                ->get();

            foreach ($listaPaquetes as $paquete) {
                $cotizacion->items()->create([
                    'paquete_id'      => $paquete->id,
                    'descripcion'     => $paquete->nombre,
                    'cantidad'        => (int) $paquetes[$paquete->id],
                    'precio_unitario' => $paquete->precio,
                ]);
            }
        });

        return redirect(route('landing') . '#contacto')
            ->with('exito', 'Tu solicitud de cotización fue enviada. Pronto te responderemos.');
    }
}