@extends('layouts.admin')

@section('contenido')

<div class="space-y-6">

    <div>
        <h1 class="text-3xl font-bold text-[#205A3C]">Solicitudes de cotización</h1>
        <p class="mt-1 text-sm text-gray-500">
            Revisa y atiende las solicitudes que envían los clientes desde el sitio.
        </p>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-wrap gap-2">
        @php
            $filtros = ['' => 'Todas', 'pendiente' => 'Pendientes', 'aprobada' => 'Aprobadas', 'rechazada' => 'Rechazadas'];
        @endphp

        @foreach ($filtros as $valor => $texto)
            <a href="{{ route('admin.cotizaciones.index', $valor ? ['estado' => $valor] : []) }}"
               class="rounded-xl px-4 py-2 text-sm font-semibold transition
                      {{ request('estado', '') === $valor ? 'bg-[#205A3C] text-white' : 'border border-gray-300 text-gray-600 hover:bg-gray-100' }}">
                {{ $texto }}
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#E2DED0] bg-white shadow-sm">

        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-bold text-gray-800">Listado de solicitudes</h2>
            <p class="text-sm text-gray-500">Total de resultados: {{ $cotizaciones->total() }}</p>
        </div>

        @if ($cotizaciones->count() > 0)

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#F5F3EB] text-xs uppercase text-gray-600">
                        <tr>
                            <th class="px-6 py-4">N.º</th>
                            <th class="px-6 py-4">Cliente</th>
                            <th class="px-6 py-4">Fecha</th>
                            <th class="px-6 py-4">Artículos</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Estado</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach ($cotizaciones as $cotizacion)
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-6 py-4 font-semibold text-gray-800">#{{ $cotizacion->id }}</td>

                                <td class="px-6 py-4">
                                    <p class="font-semibold text-gray-800">{{ $cotizacion->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $cotizacion->user->email }}</p>
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $cotizacion->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">{{ $cotizacion->items->count() }}</td>

                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    L. {{ number_format($cotizacion->total, 2) }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($cotizacion->estado === 'pendiente')
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Pendiente</span>
                                    @elseif ($cotizacion->estado === 'aprobada')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Aprobada</span>
                                    @else
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Rechazada</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.cotizaciones.show', $cotizacion) }}"
                                       class="rounded-lg bg-blue-50 px-3 py-2 text-blue-700 transition hover:bg-blue-100">
                                        Ver
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 px-6 py-5">
                {{ $cotizaciones->links() }}
            </div>

        @else

            <div class="px-6 py-16 text-center">
                <h3 class="text-lg font-bold text-gray-800">No hay solicitudes</h3>
                <p class="mt-2 text-sm text-gray-500">Cuando un cliente envíe una cotización aparecerá aquí.</p>
            </div>

        @endif

    </div>

</div>

@endsection