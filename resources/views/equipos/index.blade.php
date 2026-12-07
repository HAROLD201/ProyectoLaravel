@extends('layouts.admin')

@section('contenido')
<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Herramientas y equipos</h1>
            <p class="mt-1 text-sm text-gray-500">Administra las herramientas y equipos de jardinería.</p>
        </div>

        <a href="{{ route('equipos.create') }}"
           class="rounded-lg bg-[#205A3C] px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#2E704B]">
            + Registrar equipo
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <h2 class="font-bold text-gray-800">Equipos registrados</h2>
            <p class="mt-1 text-sm text-gray-500">
                Total: {{ $equipos->total() }} equipos
            </p>
        </div>

        <form method="GET" action="{{ route('equipos.index') }}"
              class="grid grid-cols-1 gap-3 border-b border-gray-100 bg-gray-50 p-5 md:grid-cols-4">

            <input type="text" name="buscar" value="{{ request('buscar') }}"
                   placeholder="Buscar por nombre..."
                   class="rounded-lg border-gray-300 text-sm focus:border-[#205A3C] focus:ring-[#205A3C]">

            <select name="categoria"
                    class="rounded-lg border-gray-300 text-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                <option value="">Todas las categorías</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria }}" @selected(request('categoria') == $categoria)>
                        {{ $categoria }}
                    </option>
                @endforeach
            </select>

            <select name="estado"
                    class="rounded-lg border-gray-300 text-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                <option value="">Todos los estados</option>
                <option value="Activo" @selected(request('estado') == 'Activo')>Activo</option>
                <option value="Inactivo" @selected(request('estado') == 'Inactivo')>Inactivo</option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 rounded-lg bg-[#205A3C] px-4 py-2 text-sm font-semibold text-white hover:bg-[#2E704B]">
                    Buscar
                </button>

                <a href="{{ route('equipos.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-100">
                    Limpiar
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Equipo</th>
                        <th class="px-6 py-4">Categoría</th>
                        <th class="px-6 py-4">Cantidad</th>
                        <th class="px-6 py-4">Disponibles</th>
                        <th class="px-6 py-4">Alquiler</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($equipos as $equipo)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $equipo->nombre }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $equipo->categoria }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $equipo->cantidad_total }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-700">
                                {{ $equipo->cantidad_disponible }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                L {{ number_format($equipo->precio_alquiler, 2) }}
                            </td>

                            <td class="px-6 py-4">
                                @if($equipo->estado === 'Activo')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                        Activo
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                        Inactivo
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-3">
                                    <a href="{{ route('equipos.show', $equipo) }}"
                                       class="font-semibold text-blue-700 hover:underline">
                                        Ver
                                    </a>

                                    <a href="{{ route('equipos.edit', $equipo) }}"
                                       class="font-semibold text-[#205A3C] hover:underline">
                                        Editar
                                    </a>

                                    <form action="{{ route('equipos.destroy', $equipo) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este equipo?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="font-semibold text-red-600 hover:underline">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                No hay equipos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 p-5">
            {{ $equipos->links() }}
        </div>
    </div>
</div>
@endsection
