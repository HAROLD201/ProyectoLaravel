@extends('layouts.admin')

@section('contenido')
<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Proyectos</h1>
            <p class="mt-1 text-sm text-gray-500">Administra los proyectos de jardinería y paisajismo.</p>
        </div>

        <a href="{{ route('proyectos.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-[#205A3C] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B]">
            + Nuevo proyecto
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('proyectos.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">Buscar proyecto</label>
                <input type="text" name="buscar" value="{{ request('buscar') }}"
                    placeholder="Nombre, ubicación o cliente"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">Estado</label>
                <select name="estado"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                    <option value="">Todos los estados</option>
                    <option value="pendiente" @selected(request('estado') === 'pendiente')>Pendiente</option>
                    <option value="en_proceso" @selected(request('estado') === 'en_proceso')>En proceso</option>
                    <option value="completado" @selected(request('estado') === 'completado')>Completado</option>
                    <option value="cancelado" @selected(request('estado') === 'cancelado')>Cancelado</option>
                    <option value="publicado" @selected(request('estado') === 'publicado')>Publicado</option>
                    <option value="oculto" @selected(request('estado') === 'oculto')>Oculto</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="rounded-lg bg-[#205A3C] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#2E704B]">
                    Buscar
                </button>

                <a href="{{ route('proyectos.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                    Limpiar
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-[#F5F3EB]">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-600">Proyecto</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-600">Cliente</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-600">Fechas</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-600">Presupuesto</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-gray-600">Estado</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase text-gray-600">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($proyectos as $proyecto)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($proyecto->imagen)
                                        <img src="{{ asset('storage/' . $proyecto->imagen) }}"
                                            class="h-12 w-12 rounded-lg object-cover" alt="{{ $proyecto->nombre }}">
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-[#F5F3EB] text-xl">
                                            🌿
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $proyecto->nombre }}</p>
                                        <p class="text-xs text-gray-500">{{ $proyecto->ubicacion }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $proyecto->cliente->nombre ?? 'Sin cliente' }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600">
                                <p>{{ $proyecto->fecha_inicio?->format('d/m/Y') }}</p>
                                <p class="text-xs text-gray-400">
                                    {{ $proyecto->fecha_fin?->format('d/m/Y') ?? 'Sin fecha final' }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-sm font-medium text-gray-700">
                                L {{ number_format($proyecto->presupuesto, 2) }}
                            </td>

                            <td class="px-6 py-4">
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

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $colores[$proyecto->estado] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst(str_replace('_', ' ', $proyecto->estado)) }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-3 text-sm">
                                    <a href="{{ route('proyectos.show', $proyecto) }}"
                                        class="font-medium text-blue-600 hover:text-blue-800">
                                        Ver
                                    </a>

                                    <a href="{{ route('proyectos.edit', $proyecto) }}"
                                        class="font-medium text-[#205A3C] hover:text-[#2E704B]">
                                        Editar
                                    </a>

                                    <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST"
                                        onsubmit="return confirm('¿Estás seguro de eliminar este proyecto?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="text-4xl">🌱</div>
                                <p class="mt-3 font-semibold text-gray-700">No hay proyectos registrados</p>
                                <p class="mt-1 text-sm text-gray-500">Registra tu primer proyecto para comenzar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 px-6 py-4">
            {{ $proyectos->links() }}
        </div>
    </div>

</div>
@endsection
