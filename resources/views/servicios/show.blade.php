@extends('layouts.admin')

@section('contenido')

<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <a href="{{ route('servicios.index') }}"
               class="text-sm font-semibold text-[#205A3C] hover:text-[#2E704B]">
                ← Volver a servicios
            </a>

            <h1 class="mt-3 text-3xl font-bold text-[#205A3C]">
                Detalles del servicio
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Información completa del servicio registrado.
            </p>
        </div>

        <a href="{{ route('servicios.edit', $servicio) }}"
           class="inline-flex items-center justify-center rounded-xl bg-[#205A3C] px-5 py-3 font-semibold text-white transition hover:bg-[#2E704B]">
            Editar servicio
        </a>

    </div>

    <div class="overflow-hidden rounded-2xl border border-[#E2DED0] bg-white shadow-sm">

        @if ($servicio->imagen)
            <div class="h-64 w-full bg-[#EDF3EA] sm:h-80">
                <img
                    src="{{ asset('storage/' . $servicio->imagen) }}"
                    alt="{{ $servicio->nombre }}"
                    class="h-full w-full object-cover">
            </div>
        @else
            <div class="flex h-52 items-center justify-center bg-[#EDF3EA]">
                <span class="text-7xl">🌿</span>
            </div>
        @endif

        <div class="space-y-6 p-6 sm:p-8">

            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">

                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-gray-400">
                        Servicio de jardinería
                    </p>

                    <h2 class="mt-2 text-2xl font-bold text-gray-800">
                        {{ $servicio->nombre }}
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Categoría:
                        {{ $servicio->categoria?->nombre ?? 'Sin categoría' }}
                    </p>
                </div>

                <div>
                    @if ($servicio->estado === 'activo')
                        <span class="rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">
                            Activo
                        </span>
                    @else
                        <span class="rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">
                            Inactivo
                        </span>
                    @endif
                </div>

            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div class="rounded-xl bg-[#F5F3EB] p-5">
                    <p class="text-sm font-medium text-gray-500">
                        Precio base
                    </p>

                    <p class="mt-2 text-2xl font-bold text-[#205A3C]">
                        L. {{ number_format($servicio->precio, 2) }}
                    </p>
                </div>

                <div class="rounded-xl bg-[#F5F3EB] p-5">
                    <p class="text-sm font-medium text-gray-500">
                        Duración estimada
                    </p>

                    <p class="mt-2 text-2xl font-bold text-[#205A3C]">
                        {{ $servicio->duracion_estimada }} minutos
                    </p>
                </div>

            </div>

            <div>
                <h3 class="text-lg font-bold text-gray-800">
                    Descripción
                </h3>

                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-gray-600">
                    {{ $servicio->descripcion ?: 'No se ha agregado una descripción para este servicio.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 border-t border-gray-100 pt-5 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-semibold uppercase text-gray-400">
                        Fecha de registro
                    </p>

                    <p class="mt-1 text-sm text-gray-700">
                        {{ $servicio->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase text-gray-400">
                        Última actualización
                    </p>

                    <p class="mt-1 text-sm text-gray-700">
                        {{ $servicio->updated_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                    </p>
                </div>

            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-6 sm:flex-row">

                <a href="{{ route('servicios.index') }}"
                   class="rounded-xl border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                    Regresar
                </a>

                <a href="{{ route('servicios.edit', $servicio) }}"
                   class="rounded-xl bg-[#205A3C] px-6 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                    Editar servicio
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
