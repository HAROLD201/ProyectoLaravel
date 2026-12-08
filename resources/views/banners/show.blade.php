@extends('layouts.admin')

@section('contenido')
<div class="mx-auto max-w-4xl space-y-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">Detalles del banner</h1>
        <p class="mt-1 text-sm text-gray-500">
            Consulta toda la información del banner seleccionado.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-6 py-5">
            <h2 class="text-xl font-bold text-gray-800">
                {{ $banner->titulo }}
            </h2>
        </div>

        <div class="space-y-6 p-6 sm:p-8">

            <div>
                <img
                    src="{{ asset('storage/' . $banner->imagen) }}"
                    alt="{{ $banner->titulo }}"
                    class="max-h-96 w-full rounded-xl border border-gray-200 object-cover"
                >
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div class="sm:col-span-2">
                    <p class="mb-2 text-xs font-bold uppercase tracking-wide text-gray-500">
                        Descripción
                    </p>
                    <p class="text-sm leading-relaxed text-gray-800">
                        {{ $banner->descripcion ?: 'Sin descripción' }}
                    </p>
                </div>

                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-wide text-gray-500">
                        Enlace del botón
                    </p>
                    <p class="text-sm text-gray-800">
                        {{ $banner->enlace ?: 'Sin enlace' }}
                    </p>
                </div>

                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-wide text-gray-500">
                        Orden de aparición
                    </p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $banner->orden }}
                    </p>
                </div>

                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-wide text-gray-500">
                        Estado
                    </p>

                    @if($banner->activo)
                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                            Activo
                        </span>
                    @else
                        <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                            Inactivo
                        </span>
                    @endif
                </div>

            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-6 sm:flex-row">

                <a
                    href="{{ route('banners.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-100"
                >
                    Volver
                </a>

                <a
                    href="{{ route('banners.edit', $banner) }}"
                    class="rounded-lg bg-[#205A3C] px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#2E704B]"
                >
                    Editar banner
                </a>

            </div>

        </div>
    </div>
</div>
@endsection
