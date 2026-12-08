@extends('layouts.admin')

@section('contenido')

<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold text-[#205A3C]">Solicitud #{{ $cotizacion->id }}</h1>
            <p class="mt-1 text-sm text-gray-500">
                Enviada por {{ $cotizacion->user->name }} el {{ $cotizacion->created_at->format('d/m/Y H:i') }}
            </p>
        </div>

        <a href="{{ route('admin.cotizaciones.index') }}"
           class="rounded-xl border border-gray-300 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
            Volver a la lista
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl border border-[#E2DED0] bg-white p-6 shadow-sm">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <p class="text-xs uppercase text-gray-500">Cliente</p>
                <p class="font-semibold text-gray-800">{{ $cotizacion->user->name }}</p>
                <p class="text-sm text-gray-500">{{ $cotizacion->user->email }}</p>
            </div>

            <div>
                <p class="text-xs uppercase text-gray-500">Estado</p>
                @if ($cotizacion->estado === 'pendiente')
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Pendiente</span>
                @elseif ($cotizacion->estado === 'aprobada')
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Aprobada</span>
                @else
                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Rechazada</span>
                @endif
            </div>

            <div>
                <p class="text-xs uppercase text-gray-500">Total cotizado</p>
                <p class="text-xl font-bold text-[#205A3C]">L. {{ number_format($cotizacion->total, 2) }}</p>
            </div>
        </div>

        @if ($cotizacion->mensaje)
            <div class="mt-5 rounded-xl bg-[#F5F3EB] p-4">
                <p class="text-xs uppercase text-gray-500">Mensaje del cliente</p>
                <p class="mt-1 text-gray-700">{{ $cotizacion->mensaje }}</p>
            </div>
        @endif
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#E2DED0] bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-bold text-gray-800">Artículos solicitados</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F5F3EB] text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-6 py-4">Artículo</th>
                        <th class="px-6 py-4">Tipo</th>
                        <th class="px-6 py-4">Cantidad</th>
                        <th class="px-6 py-4">Precio unitario</th>
                        <th class="px-6 py-4">Subtotal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ($cotizacion->items as $item)
                        <tr>
                            <td class="px-6 py-4 font-semibold text-gray-800">{{ $item->descripcion }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $item->paquete_id ? 'Paquete' : 'Servicio' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $item->cantidad }}</td>
                            <td class="px-6 py-4 text-gray-600">L. {{ number_format($item->precio_unitario, 2) }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                L. {{ number_format($item->cantidad * $item->precio_unitario, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($cotizacion->estado === 'pendiente')

        <div class="rounded-2xl border border-[#E2DED0] bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-gray-800">Atender solicitud</h2>

            <form method="POST">
                @csrf
                @method('PATCH')

                <label for="respuesta" class="mb-2 block text-sm font-semibold text-gray-700">
                    Respuesta para el cliente (opcional)
                </label>

                <textarea id="respuesta" name="respuesta" rows="3"
                          class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">{{ old('respuesta') }}</textarea>

                <div class="mt-4 flex flex-wrap gap-3">
                    <button type="submit"
                            formaction="{{ route('admin.cotizaciones.aprobar', $cotizacion) }}"
                            class="rounded-xl bg-[#205A3C] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                        Aprobar
                    </button>

                    <button type="submit"
                            formaction="{{ route('admin.cotizaciones.rechazar', $cotizacion) }}"
                            class="rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                        Rechazar
                    </button>
                </div>
            </form>
        </div>

    @else

        <div class="rounded-2xl border border-[#E2DED0] bg-white p-6 shadow-sm">
            <h2 class="mb-2 text-lg font-bold text-gray-800">Solicitud atendida</h2>
            <p class="text-sm text-gray-600">
                Atendida por {{ $cotizacion->atendidaPor?->name ?? 'un empleado' }}
                el {{ $cotizacion->atendida_en?->format('d/m/Y H:i') }}.
            </p>

            @if ($cotizacion->respuesta)
                <p class="mt-3 rounded-xl bg-[#F5F3EB] p-4 text-gray-700">{{ $cotizacion->respuesta }}</p>
            @endif
        </div>

    @endif

</div>

@endsection