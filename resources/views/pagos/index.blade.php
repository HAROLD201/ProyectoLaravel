@extends('layouts.admin')

@section('contenido')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-800">Gestión de pagos</h1>
            <p class="mt-1 text-sm text-gray-500">Administra los pagos realizados por los proyectos.</p>
        </div>
        <a href="{{ route('pagos.create') }}" class="inline-flex items-center justify-center rounded-lg bg-[#205A3C] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2E704B]">
            <span class="mr-2 text-lg">＋</span> Registrar pago
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <form action="{{ route('pagos.index') }}" method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="xl:col-span-2">
                <label for="buscar" class="mb-1.5 block text-sm font-medium text-gray-700">Buscar</label>
                <input id="buscar" type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Proyecto o cliente..." class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-[#205A3C] focus:ring-2 focus:ring-[#205A3C]/15">
            </div>
            <div>
                <label for="estado" class="mb-1.5 block text-sm font-medium text-gray-700">Estado</label>
                <select id="estado" name="estado" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-[#205A3C] focus:ring-2 focus:ring-[#205A3C]/15">
                    <option value="">Todos los estados</option>
                    <option value="completado" @selected(request('estado') === 'completado')>Completado</option>
                    <option value="anulado" @selected(request('estado') === 'anulado')>Anulado</option>
                </select>
            </div>
            <div>
                <label for="metodo_pago" class="mb-1.5 block text-sm font-medium text-gray-700">Método</label>
                <select id="metodo_pago" name="metodo_pago" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-[#205A3C] focus:ring-2 focus:ring-[#205A3C]/15">
                    <option value="">Todos</option>
                    @foreach(['Efectivo', 'Transferencia', 'Tarjeta', 'Cheque', 'Otro'] as $metodo)
                        <option value="{{ $metodo }}" @selected(request('metodo_pago') === $metodo)>{{ $metodo }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap items-end gap-2 md:col-span-2 xl:col-span-4">
                <button type="submit" class="rounded-lg bg-[#205A3C] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#2E704B]">Buscar</button>
                <a href="{{ route('pagos.index') }}" class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">Limpiar</a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-800">Pagos registrados</h2>
            <p class="mt-1 text-sm text-gray-500">Listado de abonos asociados a los proyectos.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-[#F5F3EB]">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Proyecto</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Cliente</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Fecha</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Método</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-600">Monto</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-600">Estado</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-600">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($pagos as $pago)
                        <tr class="transition hover:bg-gray-50">
                            <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-gray-800">{{ $pago->proyecto->nombre }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">{{ $pago->proyecto->cliente->nombre }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">{{ $pago->fecha_pago->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">{{ $pago->metodo_pago }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-semibold text-gray-800">L {{ number_format($pago->monto, 2) }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                @if($pago->estado === 'completado')
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">Completado</span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">Anulado</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('pagos.show', $pago) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100">Ver</a>
                                    <a href="{{ route('pagos.edit', $pago) }}" class="rounded-lg border border-[#205A3C]/20 px-3 py-1.5 text-xs font-semibold text-[#205A3C] transition hover:bg-[#205A3C]/5">Editar</a>
                                    <form action="{{ route('pagos.destroy', $pago) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este pago?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="font-medium text-gray-700">Todavía no hay pagos registrados.</p>
                                <p class="mt-1 text-sm text-gray-500">Cuando registres un pago, aparecerá en esta tabla.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pagos->hasPages())
            <div class="border-t border-gray-200 px-5 py-4">
                {{ $pagos->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
