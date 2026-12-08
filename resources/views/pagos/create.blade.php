@extends('layouts.admin')

@section('contenido')
<div class="space-y-6">
    <div>
        <a href="{{ route('pagos.index') }}" class="text-sm font-semibold text-[#205A3C] transition hover:text-[#2E704B]">← Volver a pagos</a>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-800">Registrar pago</h1>
        <p class="mt-1 text-sm text-gray-500">Registra un abono correspondiente a un proyecto.</p>
    </div>

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($proyectos->isEmpty())
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
            No hay proyectos con saldo pendiente para registrar un nuevo pago.
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm xl:col-span-2">
                <form action="{{ route('pagos.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="proyecto_id" class="mb-1.5 block text-sm font-semibold text-gray-700">Proyecto</label>
                        <select name="proyecto_id" id="proyecto_id" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-[#205A3C] focus:ring-2 focus:ring-[#205A3C]/15">
                            <option value="">Selecciona un proyecto</option>
                            @foreach($proyectos as $proyecto)
                                <option value="{{ $proyecto->id }}" data-cliente="{{ $proyecto->cliente->nombre }}" data-presupuesto="{{ $proyecto->presupuesto }}" data-pagado="{{ $proyecto->total_pagado }}" data-saldo="{{ $proyecto->saldo_pendiente }}" @selected(old('proyecto_id') == $proyecto->id)>
                                    {{ $proyecto->nombre }} — {{ $proyecto->cliente->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="monto" class="mb-1.5 block text-sm font-semibold text-gray-700">Monto del pago (L)</label>
                            <input type="number" name="monto" id="monto" step="0.01" min="0.01" value="{{ old('monto') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-[#205A3C] focus:ring-2 focus:ring-[#205A3C]/15">
                        </div>
                        <div>
                            <label for="fecha_pago" class="mb-1.5 block text-sm font-semibold text-gray-700">Fecha del pago</label>
                            <input type="date" name="fecha_pago" id="fecha_pago" value="{{ old('fecha_pago', now()->format('Y-m-d')) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-[#205A3C] focus:ring-2 focus:ring-[#205A3C]/15">
                        </div>
                        <div>
                            <label for="metodo_pago" class="mb-1.5 block text-sm font-semibold text-gray-700">Método de pago</label>
                            <select name="metodo_pago" id="metodo_pago" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-[#205A3C] focus:ring-2 focus:ring-[#205A3C]/15">
                                <option value="">Selecciona un método</option>
                                @foreach(['Efectivo', 'Transferencia', 'Tarjeta', 'Cheque', 'Otro'] as $metodo)
                                    <option value="{{ $metodo }}" @selected(old('metodo_pago') === $metodo)>{{ $metodo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="referencia" class="mb-1.5 block text-sm font-semibold text-gray-700">Referencia o comprobante</label>
                            <input type="text" name="referencia" id="referencia" maxlength="255" value="{{ old('referencia') }}" placeholder="Número de transferencia o recibo" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-[#205A3C] focus:ring-2 focus:ring-[#205A3C]/15">
                        </div>
                    </div>

                    <div>
                        <label for="observaciones" class="mb-1.5 block text-sm font-semibold text-gray-700">Observaciones</label>
                        <textarea name="observaciones" id="observaciones" rows="4" placeholder="Información adicional del pago..." class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-[#205A3C] focus:ring-2 focus:ring-[#205A3C]/15">{{ old('observaciones') }}</textarea>
                    </div>

                    <div class="flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-5">
                        <a href="{{ route('pagos.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">Cancelar</a>
                        <button type="submit" class="rounded-lg bg-[#205A3C] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2E704B]">Registrar pago</button>
                    </div>
                </form>
            </div>

            <div class="h-fit rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-800">Resumen del proyecto</h2>
                <p class="mt-1 text-sm text-gray-500">Información financiera del proyecto seleccionado.</p>
                <div id="resumenVacio" class="py-8 text-center text-sm text-gray-500">Selecciona un proyecto para consultar su saldo.</div>
                <div id="resumenProyecto" class="mt-5 hidden space-y-4">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Cliente</p>
                        <p id="clienteProyecto" class="mt-1 font-semibold text-gray-800">-</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Presupuesto</p>
                        <p id="presupuestoProyecto" class="mt-1 text-lg font-bold text-gray-800">L 0.00</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Total pagado</p>
                        <p id="pagadoProyecto" class="mt-1 text-lg font-bold text-[#205A3C]">L 0.00</p>
                    </div>
                    <div class="rounded-lg bg-[#F5F3EB] p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-600">Saldo pendiente</p>
                        <p id="saldoProyecto" class="mt-1 text-2xl font-bold text-[#205A3C]">L 0.00</p>
                    </div>
                    <p class="text-xs leading-5 text-gray-500">El monto ingresado no puede superar el saldo pendiente. El sistema también valida este límite al guardar.</p>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const proyecto = document.getElementById('proyecto_id');
    const monto = document.getElementById('monto');
    if (!proyecto || !monto) return;

    const resumenVacio = document.getElementById('resumenVacio');
    const resumen = document.getElementById('resumenProyecto');
    const formato = new Intl.NumberFormat('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    function actualizarResumen() {
        const opcion = proyecto.options[proyecto.selectedIndex];
        if (!opcion || !opcion.value) {
            resumen.classList.add('hidden');
            resumenVacio.classList.remove('hidden');
            monto.removeAttribute('max');
            return;
        }

        const presupuesto = Number(opcion.dataset.presupuesto) || 0;
        const pagado = Number(opcion.dataset.pagado) || 0;
        const saldo = Number(opcion.dataset.saldo) || 0;

        document.getElementById('clienteProyecto').textContent = opcion.dataset.cliente;
        document.getElementById('presupuestoProyecto').textContent = 'L ' + formato.format(presupuesto);
        document.getElementById('pagadoProyecto').textContent = 'L ' + formato.format(pagado);
        document.getElementById('saldoProyecto').textContent = 'L ' + formato.format(saldo);

        resumenVacio.classList.add('hidden');
        resumen.classList.remove('hidden');
        monto.max = saldo.toFixed(2);
    }

    proyecto.addEventListener('change', actualizarResumen);
    actualizarResumen();
});
</script>
@endsection
