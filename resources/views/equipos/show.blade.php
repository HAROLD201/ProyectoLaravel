@extends('layouts.admin')

@section('contenido')
<div class="mx-auto max-w-4xl space-y-6">

    <div>
        <a href="{{ route('equipos.index') }}"
           class="text-sm font-semibold text-[#205A3C] hover:underline">
            ← Volver a equipos
        </a>

        <h1 class="mt-4 text-3xl font-bold text-gray-800">
            Detalles del equipo
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Información completa de la herramienta o equipo registrado.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="bg-[#205A3C] p-8 text-white">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-white text-3xl text-[#205A3C]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4L14 13l-3-3 3.7-3.7z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-2xl font-bold">{{ $equipo->nombre }}</h2>
                    <p class="mt-1 text-sm text-green-100">{{ $equipo->categoria }}</p>

                    <div class="mt-3">
                        @if($equipo->estado === 'Activo')
                            <span class="rounded-full bg-green-200 px-4 py-1 text-xs font-bold text-green-900">
                                Activo
                            </span>
                        @else
                            <span class="rounded-full bg-red-200 px-4 py-1 text-xs font-bold text-red-900">
                                Inactivo
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8">

            <h3 class="mb-6 text-lg font-bold text-gray-800">
                Información del equipo
            </h3>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div class="rounded-lg bg-[#F5F3EB] p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Identificador
                    </p>
                    <p class="mt-2 text-lg font-bold text-gray-800">
                        #{{ $equipo->id }}
                    </p>
                </div>

                <div class="rounded-lg bg-[#F5F3EB] p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Categoría
                    </p>
                    <p class="mt-2 text-lg font-bold text-gray-800">
                        {{ $equipo->categoria }}
                    </p>
                </div>

                <div class="rounded-lg bg-[#F5F3EB] p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Cantidad total
                    </p>
                    <p class="mt-2 text-2xl font-bold text-gray-800">
                        {{ $equipo->cantidad_total }}
                    </p>
                </div>

                <div class="rounded-lg bg-[#F5F3EB] p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Cantidad disponible
                    </p>
                    <p class="mt-2 text-2xl font-bold text-green-700">
                        {{ $equipo->cantidad_disponible }}
                    </p>
                </div>

                <div class="rounded-lg bg-[#F5F3EB] p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Precio de alquiler
                    </p>
                    <p class="mt-2 text-xl font-bold text-gray-800">
                        L {{ number_format($equipo->precio_alquiler, 2) }}
                    </p>
                </div>

                <div class="rounded-lg bg-[#F5F3EB] p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Estado
                    </p>
                    <p class="mt-2 text-lg font-bold text-gray-800">
                        {{ $equipo->estado }}
                    </p>
                </div>

                <div class="rounded-lg bg-[#F5F3EB] p-5 sm:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Descripción
                    </p>
                    <p class="mt-2 whitespace-pre-line text-base text-gray-800">
                        {{ $equipo->descripcion ?: 'Sin descripción registrada.' }}
                    </p>
                </div>

            </div>

            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('equipos.index') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50">
                    Volver
                </a>

                <a href="{{ route('equipos.edit', $equipo) }}"
                   class="rounded-lg bg-[#205A3C] px-6 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                    Editar equipo
                </a>

            </div>
        </div>
    </div>
</div>
@endsection
