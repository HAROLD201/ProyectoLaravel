@extends('layouts.admin')

@section('contenido')

<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold text-[#205A3C]">Categorías</h1>
            <p class="mt-1 text-sm text-gray-500">
                Administra las categorías de Jardinería Alden Paz.
            </p>
        </div>

        <a href="{{ route('categorias.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-[#205A3C] px-5 py-3 font-semibold text-white transition hover:bg-[#2E704B]">
            <span class="mr-2 text-lg">+</span>
            Nueva categoría
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            {{ session('error') }}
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

    <div class="rounded-2xl border border-[#E2DED0] bg-white p-5 shadow-sm">

        <form action="{{ route('categorias.index') }}" method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Buscar categoría
                </label>

                <input
                    type="text"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Nombre o descripción..."
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 rounded-xl bg-[#205A3C] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                    Buscar
                </button>

                <a href="{{ route('categorias.index') }}"
                   class="rounded-xl border border-gray-300 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                    Limpiar
                </a>
            </div>

        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#E2DED0] bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Listado de categorías</h2>
                <p class="text-sm text-gray-500">
                    Total de resultados: {{ $categorias->total() }}
                </p>
            </div>
        </div>

        @if ($categorias->count() > 0)

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-[#F5F3EB] text-xs uppercase text-gray-600">
                        <tr>
                            <th class="px-6 py-4">Categoría</th>
                            <th class="px-6 py-4">Descripción</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach ($categorias as $categoria)
                            <tr class="transition hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">

                                        @if ($categoria->imagen)
                                            <img
                                                src="{{ asset('storage/' . $categoria->imagen) }}"
                                                alt="{{ $categoria->nombre }}"
                                                class="h-12 w-12 rounded-xl object-cover">
                                        @else
                                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EDF3EA] text-xl">
                                                🌿
                                            </div>
                                        @endif

                                        <p class="font-semibold text-gray-800">
                                            {{ $categoria->nombre }}
                                        </p>

                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <p class="max-w-md truncate text-gray-600">
                                        {{ $categoria->descripcion ?: 'Sin descripción' }}
                                    </p>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('categorias.show', $categoria) }}"
                                           title="Ver detalles"
                                           class="rounded-lg bg-blue-50 px-3 py-2 text-blue-700 transition hover:bg-blue-100">
                                            Ver
                                        </a>

                                        <a href="{{ route('categorias.edit', $categoria) }}"
                                           title="Editar categoría"
                                           class="rounded-lg bg-amber-50 px-3 py-2 text-amber-700 transition hover:bg-amber-100">
                                            Editar
                                        </a>

                                        <form action="{{ route('categorias.destroy', $categoria) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Estás seguro de eliminar esta categoría?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    title="Eliminar categoría"
                                                    class="rounded-lg bg-red-50 px-3 py-2 text-red-700 transition hover:bg-red-100">
                                                Eliminar
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 px-6 py-5">
                {{ $categorias->links() }}
            </div>

        @else

            <div class="px-6 py-16 text-center">
                <div class="mb-4 text-5xl">🌱</div>

                <h3 class="text-lg font-bold text-gray-800">
                    No hay categorías registradas
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Registra tu primera categoría para comenzar a organizar los servicios.
                </p>

                <a href="{{ route('categorias.create') }}"
                   class="mt-5 inline-block rounded-xl bg-[#205A3C] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                    Registrar primera categoría
                </a>
            </div>

        @endif

    </div>

</div>

@endsection