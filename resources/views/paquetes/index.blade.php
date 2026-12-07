@extends('layouts.admin')

@section('contenido')

<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Paquetes de servicios</h1>
            <p class="text-sm text-gray-500 mt-1">Administra los paquetes y sus servicios asociados.</p>
        </div>

        <a href="{{ route('paquetes.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 bg-[#205A3C] text-white rounded-xl hover:bg-[#2E704B] transition font-semibold">
            + Nuevo paquete
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-100 text-green-800 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form action="{{ route('paquetes.index') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Buscar paquete</label>
                <input type="text" name="buscar" value="{{ request('buscar') }}"
                       placeholder="Nombre del paquete..."
                       class="w-full rounded-xl border-gray-300 focus:border-green-700 focus:ring-green-700">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                <select name="estado"
                        class="w-full rounded-xl border-gray-300 focus:border-green-700 focus:ring-green-700">
                    <option value="">Todos los estados</option>
                    <option value="activo" {{ request('estado') == 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="px-5 py-2.5 bg-[#205A3C] text-white rounded-xl hover:bg-[#2E704B]">
                    Buscar
                </button>

                <a href="{{ route('paquetes.index') }}"
                   class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200">
                    Limpiar
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Listado de paquetes</h2>
            <p class="text-sm text-gray-500">Total: {{ $paquetes->total() }} paquetes</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F3EB] text-gray-700">
                    <tr>
                        <th class="px-6 py-4">Paquete</th>
                        <th class="px-6 py-4">Precio</th>
                        <th class="px-6 py-4">Servicios</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($paquetes as $paquete)
                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($paquete->imagen)
                                        <img src="{{ asset('storage/'.$paquete->imagen) }}"
                                             class="w-12 h-12 rounded-lg object-cover">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-[#F5F3EB] flex items-center justify-center text-xl">
                                            🌿
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $paquete->nombre }}</p>
                                        <p class="text-xs text-gray-500">
                                            {{ Str::limit($paquete->descripcion, 55) }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-800">
                                L {{ number_format($paquete->precio, 2) }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($paquete->servicios as $servicio)
                                        <span class="px-2 py-1 bg-green-50 text-green-800 rounded-lg text-xs">
                                            {{ $servicio->nombre }}
                                        </span>
                                    @empty
                                        <span class="text-gray-400">Sin servicios</span>
                                    @endforelse
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                @if($paquete->estado == 'activo')
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                        Activo
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                        Inactivo
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('paquetes.show', $paquete) }}"
                                       class="px-3 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100">
                                        Ver
                                    </a>

                                    <a href="{{ route('paquetes.edit', $paquete) }}"
                                       class="px-3 py-2 bg-amber-50 text-amber-700 rounded-lg hover:bg-amber-100">
                                        Editar
                                    </a>

                                    <form action="{{ route('paquetes.destroy', $paquete) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este paquete?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <div class="text-4xl mb-3">🌱</div>
                                <p class="font-semibold">No hay paquetes registrados</p>
                                <p class="text-sm mt-1">Comienza creando tu primer paquete.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5">
            {{ $paquetes->links() }}
        </div>

    </div>

</div>

@endsection
