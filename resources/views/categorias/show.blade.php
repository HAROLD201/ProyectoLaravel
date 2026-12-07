@extends('layouts.admin')

@section('contenido')

<div class="mx-auto max-w-4xl space-y-6">

    <div>
        <a href="{{ route('categorias.index') }}"
           class="text-sm font-semibold text-[#205A3C] hover:text-[#2E704B]">
            ← Volver a categorías
        </a>

        <h1 class="mt-3 text-3xl font-bold text-[#205A3C]">
            Detalles de la categoría
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Consulta toda la información de esta categoría.
        </p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#E2DED0] bg-white shadow-sm">

        <div class="flex flex-col items-center gap-5 border-b border-gray-100 p-8 sm:flex-row">

            @if ($categoria->imagen)
                <img
                    src="{{ asset('storage/' . $categoria->imagen) }}"
                    alt="{{ $categoria->nombre }}"
                    class="h-36 w-36 rounded-2xl object-cover">
            @else
                <div class="flex h-36 w-36 items-center justify-center rounded-2xl bg-[#EDF3EA] text-5xl">
                    🌿
                </div>
            @endif

            <div class="text-center sm:text-left">
                <p class="text-sm font-semibold uppercase tracking-wide text-gray-400">
                    Categoría #{{ $categoria->id }}
                </p>

                <h2 class="mt-1 text-2xl font-bold text-gray-800">
                    {{ $categoria->nombre }}
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Registrada el {{ $categoria->created_at->format('d/m/Y') }}
                </p>
            </div>

        </div>

        <div class="space-y-5 p-6">

            <div>
                <h3 class="mb-2 text-sm font-semibold text-gray-500">
                    Descripción
                </h3>

                <p class="whitespace-pre-line text-gray-800">
                    {{ $categoria->descripcion ?: 'Esta categoría no tiene descripción.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 border-t border-gray-100 pt-5 sm:grid-cols-2">

                <div>
                    <p class="text-sm font-semibold text-gray-500">
                        Fecha de creación
                    </p>

                    <p class="mt-1 text-gray-800">
                        {{ $categoria->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-semibold text-gray-500">
                        Última actualización
                    </p>

                    <p class="mt-1 text-gray-800">
                        {{ $categoria->updated_at->format('d/m/Y H:i') }}
                    </p>
                </div>

            </div>

        </div>

        <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 bg-gray-50 px-6 py-5 sm:flex-row">

            <a href="{{ route('categorias.index') }}"
               class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                Volver
            </a>

            <a href="{{ route('categorias.edit', $categoria) }}"
               class="rounded-xl bg-[#205A3C] px-6 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                Editar categoría
            </a>

        </div>

    </div>

</div>

@endsection
