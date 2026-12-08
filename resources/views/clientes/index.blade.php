
@extends('layouts.admin')

@section('titulo', 'Clientes - Jardinería Alden Paz')

@section('contenido')

<div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-[#205A3C]">Gestión de clientes</h1>
        <p class="mt-1 text-sm text-gray-500">Administra las personas y empresas registradas.</p>
    </div>

    <a href="{{ route('clientes.create') }}"
       class="inline-flex items-center justify-center rounded-lg bg-[#205A3C] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2E704B]">
        + Registrar cliente
    </a>
</div>

@if (session('success'))
    <div class="mb-6 rounded-lg border border-green-200 bg-green-100 p-4 text-sm text-green-800">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-6 rounded-lg border border-red-200 bg-red-100 p-4 text-sm text-red-800">
        {{ session('error') }}
    </div>
@endif

<div class="mb-6 rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
    <h2 class="mb-4 font-bold text-[#205A3C]">Buscar clientes</h2>

    <form method="GET" action="{{ route('clientes.index') }}">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="xl:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-gray-700">Buscar cliente</label>
                <input
                    type="text"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Nombre, identidad o empresa"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Tipo de cliente</label>
                <select name="tipo_cliente"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">
                    <option value="">Todos</option>
                    <option value="Persona" @selected(request('tipo_cliente') === 'Persona')>Persona</option>
                    <option value="Empresa" @selected(request('tipo_cliente') === 'Empresa')>Empresa</option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Estado</label>
                <select name="estado"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">
                    <option value="">Todos</option>
                    <option value="Activo" @selected(request('estado') === 'Activo')>Activo</option>
                    <option value="Inactivo" @selected(request('estado') === 'Inactivo')>Inactivo</option>
                </select>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-2">
            <button type="submit"
                    class="rounded-lg bg-[#205A3C] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                Buscar
            </button>

            <a href="{{ route('clientes.index') }}"
               class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                Limpiar filtros
            </a>
        </div>
    </form>
</div>

<div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
    <div class="border-b border-gray-100 p-6">
        <h2 class="font-bold text-[#205A3C]">Clientes registrados</h2>
        <p class="mt-1 text-sm text-gray-500">
            Total de resultados: {{ $clientes->total() }}
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F5F3EB] text-xs uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="px-6 py-4">Cliente</th>
                    <th class="px-6 py-4">Tipo</th>
                    <th class="px-6 py-4">Identidad</th>
                    <th class="px-6 py-4">Teléfono</th>
                    <th class="px-6 py-4">Estado</th>
                    <th class="px-6 py-4 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse ($clientes as $cliente)
                    <tr class="transition hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-800">{{ $cliente->nombre }}</div>

                            @if ($cliente->nombre_empresa)
                                <div class="mt-1 text-xs text-gray-500">{{ $cliente->nombre_empresa }}</div>
                            @endif

                            <div class="mt-1 text-xs text-gray-500">
                                {{ $cliente->email ?: 'Sin correo' }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $cliente->tipo_cliente === 'Empresa' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{ $cliente->tipo_cliente }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $cliente->identidad ?: 'No registrada' }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $cliente->telefono ?: 'No registrado' }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $cliente->estado === 'Activo' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                {{ $cliente->estado }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-wrap items-center justify-center gap-2">
                                <a href="{{ route('clientes.show', $cliente) }}"
                                   class="rounded-lg bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-800 transition hover:bg-blue-200">
                                    Ver
                                </a>

                                <a href="{{ route('clientes.edit', $cliente) }}"
                                   class="rounded-lg bg-green-100 px-3 py-2 text-xs font-semibold text-green-800 transition hover:bg-green-200">
                                    Editar
                                </a>

                                <form method="POST"
                                      action="{{ route('clientes.destroy', $cliente) }}"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar a {{ addslashes($cliente->nombre) }}?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-800 transition hover:bg-red-200">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            No se encontraron clientes registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-gray-100 p-6">
        {{ $clientes->links() }}
    </div>
</div>

@endsection
