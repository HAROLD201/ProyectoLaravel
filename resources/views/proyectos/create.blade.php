@extends('layouts.admin')

@section('contenido')
<div class="mx-auto max-w-5xl space-y-6">

    <div>
        <a href="{{ route('proyectos.index') }}" class="text-sm font-medium text-[#205A3C] hover:underline">
            ← Volver a proyectos
        </a>
        <h1 class="mt-3 text-2xl font-bold text-gray-800">Registrar proyecto</h1>
        <p class="mt-1 text-sm text-gray-500">Completa la información del nuevo proyecto.</p>
    </div>

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Revisa los siguientes errores:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('proyectos.store') }}" method="POST" enctype="multipart/form-data"
        class="space-y-6">
        @csrf

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 border-b border-gray-100 pb-3 text-lg font-semibold text-gray-800">
                Información general
            </h2>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700">Nombre del proyecto *</label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" required maxlength="150"
                        placeholder="Ej. Diseño de jardín residencial"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Cliente *</label>
                    <select name="cliente_id" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                        <option value="">Seleccionar cliente</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>
                                {{ $cliente->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Paquete</label>
                    <select name="paquete_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                        <option value="">Sin paquete</option>
                        @foreach($paquetes as $paquete)
                            <option value="{{ $paquete->id }}" @selected(old('paquete_id') == $paquete->id)>
                                {{ $paquete->nombre }} - L {{ number_format($paquete->precio, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700">Descripción</label>
                    <textarea name="descripcion" rows="4"
                        placeholder="Describe los detalles del proyecto..."
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">{{ old('descripcion') }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700">Ubicación *</label>
                    <input type="text" name="ubicacion" value="{{ old('ubicacion') }}" required maxlength="255"
                        placeholder="Dirección o ubicación del proyecto"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                </div>

            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 border-b border-gray-100 pb-3 text-lg font-semibold text-gray-800">
                Planificación y presupuesto
            </h2>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Fecha de inicio *</label>
                    <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio') }}" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Fecha de finalización</label>
                    <input type="date" name="fecha_fin" value="{{ old('fecha_fin') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Área (m²)</label>
                    <input type="number" name="area" value="{{ old('area') }}" min="0" step="0.01"
                        placeholder="Ej. 250.00"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Presupuesto (L) *</label>
                    <input type="number" name="presupuesto" value="{{ old('presupuesto') }}" min="0" step="0.01" required
                        placeholder="Ej. 15000.00"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Estado *</label>
                    <select name="estado" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                        <option value="pendiente" @selected(old('estado', 'pendiente') === 'pendiente')>Pendiente</option>
                        <option value="en_proceso" @selected(old('estado') === 'en_proceso')>En proceso</option>
                        <option value="completado" @selected(old('estado') === 'completado')>Completado</option>
                        <option value="cancelado" @selected(old('estado') === 'cancelado')>Cancelado</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Imagen del proyecto</label>
                    <input type="file" name="imagen" accept="image/*"
                        class="w-full rounded-lg border border-gray-300 p-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-[#205A3C] file:px-3 file:py-2 file:text-white">
                    <p class="mt-1 text-xs text-gray-400">Máximo 5 MB.</p>
                </div>

            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-2 text-lg font-semibold text-gray-800">Servicios del proyecto *</h2>
            <p class="mb-5 text-sm text-gray-500">Selecciona uno o varios servicios que se realizarán.</p>

            @if($servicios->isEmpty())
                <p class="rounded-lg bg-yellow-50 p-4 text-sm text-yellow-700">
                    No hay servicios activos disponibles. Registra o activa servicios antes de continuar.
                </p>
            @else
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach($servicios as $servicio)
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-4 transition hover:border-[#205A3C] hover:bg-[#F5F3EB]">
                            <input type="checkbox" name="servicios[]" value="{{ $servicio->id }}"
                                @checked(in_array($servicio->id, old('servicios', [])))
                                class="mt-1 rounded border-gray-300 text-[#205A3C] focus:ring-[#205A3C]">
                            <span>
                                <span class="block font-medium text-gray-800">{{ $servicio->nombre }}</span>
                                <span class="mt-1 block text-sm text-gray-500">
                                    L {{ number_format($servicio->precio, 2) }}
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('proyectos.index') }}"
                class="rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50">
                Cancelar
            </a>

            <button type="submit" @disabled($servicios->isEmpty())
                class="rounded-lg bg-[#205A3C] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B] disabled:cursor-not-allowed disabled:opacity-50">
                Registrar proyecto
            </button>
        </div>

    </form>
</div>
@endsection
