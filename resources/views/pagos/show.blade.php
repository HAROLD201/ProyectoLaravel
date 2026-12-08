@extends('layouts.admin')

@section('contenido')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('pagos.index') }}" class="text-sm font-semibold text-[#205A3C] transition hover:text-[#2E704B]">← Volver a pagos</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-800">Detalle del pago</h1>
            <p class="mt-1 text-sm text-gray-500">Consulta toda la información del pago registrado.</p>
        </div>
        <a href="{{ route('pagos.edit', $pago) }}" class="inline-flex items-center justify-center rounded-lg bg-[#205A3C] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2E704B]">Editar pago</a>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-800">Información del pago</h2>
                    <p class="mt-1 text-sm text-gray-500">Número de registro #{{ $pago->id }}</p>
                </div>
                @if($pago->estado === 'completado')
                    <span class="rounded-full bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-800">Completado</span>
                @else
                    <span class="rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-800">Anulado</span>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-6 pt-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Monto pagado</p>
                    <p class="mt-1 text-2xl font-bold text-[#205A3C]">L {{ number_format($pago->monto, 2) }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Fecha del pago</p>
                    <p class="mt-1 font-semibold text-gray-800">{{ $pago->fecha_pago->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Método de pago</p>
                    <p class="mt-1 font-semibold text-gray-800">{{ $pago->metodo_pago }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Referencia o comprobante</p>
                    <p class="mt-1 font-semibold text-gray-800">{{ $pago->referencia ?: 'No especificada' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Fecha de registro</p>
                    <p class="mt-1 font-semibold text-gray-800">{{ $pago->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Observaciones</p>
                    <div class="mt-2 rounded-lg bg-[#F5F3EB] p-4 text-sm leading-6 text-gray-700">{{ $pago->observaciones ?: 'Sin observaciones.' }}</div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-800">Proyecto relacionado</h2>
                <div class="mt-5 space-y-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Nombre del proyecto</p>
                        <p class="mt-1 font-semibold text-gray-800">{{ $pago->proyecto->nombre }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Cliente</p>
                        <p class="mt-1 font-semibold text-gray-800">{{ $pago->proyecto->cliente->nombre }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Ubicación</p>
                        <p class="mt-1 text-sm text-gray-700">{{ $pago->proyecto->ubicacion ?: 'No especificada' }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-800">Resumen financiero</h2>
                <div class="mt-5 space-y-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Presupuesto del proyecto</p>
                        <p class="mt-1 text-lg font-bold text-gray-800">L {{ number_format($pago->proyecto->presupuesto, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total pagado</p>
                        <p class="mt-1 text-lg font-bold text-[#205A3C]">L {{ number_format($pago->proyecto->total_pagado, 2) }}</p>
                    </div>
                    <div class="rounded-lg bg-[#F5F3EB] p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-600">Saldo pendiente</p>
                        <p class="mt-1 text-2xl font-bold text-[#205A3C]">L {{ number_format($pago->proyecto->saldo_pendiente, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
