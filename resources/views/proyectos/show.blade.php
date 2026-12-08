@extends('layouts.admin')

@section('contenido')
<div class="mx-auto max-w-5xl space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('proyectos.index') }}" class="text-sm font-medium text-[#205A3C] hover:underline">
                ← Volver a proyectos
            </a>
            <h1 class="mt-3 text-2xl font-bold text-gray-800">{{ $proyecto->nombre }}</h1>
            <p class="mt-1 text-sm text-gray-500">Información completa del proyecto.</p>
        </div>

        <a href="{{ route('proyectos.edit', $proyecto) }}"
            class="rounded-lg bg-[#205A3C] px-5 py-3 text-sm font-semibold text-white hover:bg-[#2E704B]">
            Editar proyecto
        </a>
    </div>

    @php
        $colores = [
            'pendiente' => 'bg-yellow-100 text-yellow-700',
            'en_proceso' => 'bg-blue-100 text-blue-700',
            'completado' => 'bg-green-100 text-green-700',
            'cancelado' => 'bg-red-100 text-red-700',
            'publicado' => 'bg-green-100 text-green-700',
            'oculto' => 'bg-gray-100 text-gray-600',
        ];
    @endphp

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        @if($proyecto->imagen)
            <img src="{{ asset('storage/' . $proyecto->imagen) }}"
                alt="{{ $proyecto->nombre }}"
                class="h-72 w-full object-cover">
        @else
            <div class="flex h-56 items-center justify-center bg-[#F5F3EB] text-6xl">
                🌿
            </div>
        @endif

        <div class="space-y-6 p-6">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-bold text-gray-800">Información general</h2>

                <span class="rounded-full px-4 py-2 text-sm font-semibold {{ $colores[$proyecto->estado] ?? 'bg-gray-100 text-gray-600' }}">
                    {{ ucfirst(str_replace('_', ' ', $proyecto->estado)) }}
                </span>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <p class="text-sm text-gray-500">Cliente</p>
                    <p class="mt-1 font-semibold text-gray-800">{{ $proyecto->cliente->nombre ?? 'Sin cliente' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Paquete</p>
                    <p class="mt-1 font-semibold text-gray-800">{{ $proyecto->paquete->nombre ?? 'Sin paquete' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Ubicación</p>
                    <p class="mt-1 font-semibold text-gray-800">{{ $proyecto->ubicacion }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Fecha de realización</p>
                    <p class="mt-1 font-semibold text-gray-800">
                        {{ $proyecto->fecha_realizacion?->format('d/m/Y') ?? 'No registrada' }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Descripción</p>
                    <p class="mt-1 whitespace-pre-line text-gray-800">
                        {{ $proyecto->descripcion ?: 'Sin descripción registrada.' }}
                    </p>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-6">
                <h2 class="mb-5 text-lg font-bold text-gray-800">Planificación y presupuesto</h2>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg bg-[#F5F3EB] p-4">
                        <p class="text-sm text-gray-500">Fecha de inicio</p>
                        <p class="mt-2 font-semibold text-gray-800">{{ $proyecto->fecha_inicio?->format('d/m/Y') }}</p>
                    </div>

                    <div class="rounded-lg bg-[#F5F3EB] p-4">
                        <p class="text-sm text-gray-500">Fecha de finalización</p>
                        <p class="mt-2 font-semibold text-gray-800">{{ $proyecto->fecha_fin?->format('d/m/Y') ?? 'Pendiente' }}</p>
                    </div>

                    <div class="rounded-lg bg-[#F5F3EB] p-4">
                        <p class="text-sm text-gray-500">Área</p>
                        <p class="mt-2 font-semibold text-gray-800">
                            {{ $proyecto->area !== null ? number_format($proyecto->area, 2) . ' m²' : 'No registrada' }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-[#F5F3EB] p-4">
                        <p class="text-sm text-gray-500">Presupuesto</p>
                        <p class="mt-2 font-semibold text-[#205A3C]">
                            L {{ number_format($proyecto->presupuesto, 2) }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-6">
                <h2 class="mb-4 text-lg font-bold text-gray-800">Servicios contratados</h2>

                @forelse($proyecto->servicios as $servicio)
                    <div class="mb-3 flex items-center justify-between rounded-lg border border-gray-200 p-4">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $servicio->nombre }}</p>
                            <p class="mt-1 text-sm text-gray-500">{{ $servicio->descripcion ?? 'Sin descripción' }}</p>
                        </div>

                        <p class="whitespace-nowrap font-semibold text-[#205A3C]">
                            L {{ number_format($servicio->precio, 2) }}
                        </p>
                    </div>
                @empty
                    <p class="rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                        No hay servicios asociados.
                    </p>
                @endforelse
            </div>

        </div>
    </div>
</div>
@endsection
