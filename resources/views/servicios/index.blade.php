@extends('layouts.admin')

@section('contenido')

<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold text-[#205A3C]">Servicios de jardinería</h1>
            <p class="mt-1 text-sm text-gray-500">
                Administra los servicios que ofrece Jardinería Alden Paz.
            </p>
        </div>

        <a href="{{ route('servicios.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-[#205A3C] px-5 py-3 font-semibold text-white transition hover:bg-[#2E704B]">
            <span class="mr-2 text-lg">+</span>
            Nuevo servicio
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

    <div class="rounded-2xl border border-[#E2DED0] bg-white p-5 shadow-sm">

        <form action="{{ route('servicios.index') }}" method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Buscar servicio
                </label>

                <input
                    type="text"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Nombre o descripción..."
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Estado
                </label>

                <select
                    name="estado"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">

                    <option value="">Todos los estados</option>
                    <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>
                        Activo
                    </option>
                    <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>
                        Inactivo
                    </option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 rounded-xl bg-[#205A3C] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                    Buscar
                </button>

                <a href="{{ route('servicios.index') }}"
                   class="rounded-xl border border-gray-300 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                    Limpiar
                </a>
            </div>

        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#E2DED0] bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Listado de servicios</h2>
                <p class="text-sm text-gray-500">
                    Total de resultados: {{ $servicios->total() }}
                </p>
            </div>
        </div>

        @if ($servicios->count() > 0)

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-[#F5F3EB] text-xs uppercase text-gray-600">
                        <tr>
                            <th class="px-6 py-4">Servicio</th>
                            <th class="px-6 py-4">Categoría</th>
                            <th class="px-6 py-4">Precio base</th>
                            <th class="px-6 py-4">Duración</th>
                            <th class="px-6 py-4">Estado</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach ($servicios as $servicio)
                            <tr class="transition hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">

                                        @if ($servicio->imagen)
                                            <img
                                                src="{{ asset('storage/' . $servicio->imagen) }}"
                                                alt="{{ $servicio->nombre }}"
                                                class="h-12 w-12 rounded-xl object-cover">
                                        @else
                                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EDF3EA] text-xl">
                                                🌿
                                            </div>
                                        @endif

                                        <div>
                                            <p class="font-semibold text-gray-800">
                                                {{ $servicio->nombre }}
                                            </p>

                                            <p class="max-w-xs truncate text-xs text-gray-500">
                                                {{ $servicio->descripcion ?: 'Sin descripción' }}
                                            </p>
                                        </div>

                                    </div>
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $servicio->categoria?->nombre ?? 'Sin categoría' }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    L. {{ number_format($servicio->precio, 2) }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $servicio->duracion_estimada }} minutos
                                </td>

                                <td class="px-6 py-4">
                                    @if ($servicio->estado === 'activo')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Activo
                                        </span>
                                    @else
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Inactivo
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('servicios.show', $servicio) }}"
                                           title="Ver detalles"
                                           class="rounded-lg bg-blue-50 px-3 py-2 text-blue-700 transition hover:bg-blue-100">
                                            Ver
                                        </a>

                                        <a href="{{ route('servicios.edit', $servicio) }}"
                                           title="Editar servicio"
                                           class="rounded-lg bg-amber-50 px-3 py-2 text-amber-700 transition hover:bg-amber-100">
                                            Editar
                                        </a>

                                        <form action="{{ route('servicios.destroy', $servicio) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Estás seguro de eliminar este servicio?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    title="Eliminar servicio"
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
                {{ $servicios->links() }}
            </div>

        @else

            <div class="px-6 py-16 text-center">
                <div class="mb-4 text-5xl">🌱</div>

                <h3 class="text-lg font-bold text-gray-800">
                    No hay servicios registrados
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Registra tu primer servicio de jardinería para comenzar.
                </p>

                <a href="{{ route('servicios.create') }}"
                   class="mt-5 inline-block rounded-xl bg-[#205A3C] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                    Registrar primer servicio
                </a>
            </div>

        @endif

    </div>

</div>

@endsection
