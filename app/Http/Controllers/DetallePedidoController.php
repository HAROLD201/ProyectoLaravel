<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;

class DetallePedidoController extends Controller
{
    public function index()
    {
        $detalles = DetallePedido::with(['pedido', 'producto'])->get();

        return view('detalle_pedidos.index', compact('detalles'));
    }

    public function create()
    {
        $pedidos = Pedido::all();
        $productos = Producto::all();

        return view('detalle_pedidos.create', compact('pedidos', 'productos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pedido_id' => 'required|exists:pedidos,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'precio' => 'required|numeric|min:0',
        ]);

        DetallePedido::create($validated);

        return redirect()
            ->route('detalle_pedidos.index')
            ->with('success', 'Detalle del pedido creado correctamente.');
    }

    public function show(DetallePedido $detallePedido)
    {
        $detallePedido->load(['pedido', 'producto']);

        return view('detalle_pedidos.show', compact('detallePedido'));
    }

    public function edit(DetallePedido $detallePedido)
    {
        $pedidos = Pedido::all();
        $productos = Producto::all();

        return view('detalle_pedidos.edit', compact('detallePedido', 'pedidos', 'productos'));
    }

    public function update(Request $request, DetallePedido $detallePedido)
    {
        $validated = $request->validate([
            'pedido_id' => 'required|exists:pedidos,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'precio' => 'required|numeric|min:0',
        ]);

        $detallePedido->update($validated);

        return redirect()
            ->route('detalle_pedidos.index')
            ->with('success', 'Detalle del pedido actualizado correctamente.');
    }

    public function destroy(DetallePedido $detallePedido)
    {
        $detallePedido->delete();

        return redirect()
            ->route('detalle_pedidos.index')
            ->with('success', 'Detalle del pedido eliminado correctamente.');
    }
}
