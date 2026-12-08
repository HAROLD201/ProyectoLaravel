@extends('layouts.admin')

@section('contenido')
<div class="mx-auto max-w-5xl space-y-6">

    <div>
        <a href="{{ route('proyectos.index') }}" class="text-sm font-medium text-[#205A3C] hover:underline">
            ← Volver a proyectos
        </a>
        <h1 class="mt-3 text-2xl font-bold text-gray-800">Editar proyecto</h1>
        <p class="mt-1 text-sm text-gray-500">Modifica la información del proyecto seleccionado.</p>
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

    <form action="{{ route('proyectos.update', $proyecto) }}" method="POST" enctype="multipart/form-data"
        class="space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 border-b border-gray-100 pb-3 text-lg font-semibold text-gray-800">
                Información general
            </h2>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700">Nombre del proyecto *</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $proyecto->nombre) }}" required maxlength="150"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Cliente *</label>
                    <select name="cliente_id" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                        <option value="">Seleccionar cliente</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}"
                                @selected(old('cliente_id', $proyecto->cliente_id) == $cliente->id)>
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
                            <option value="{{ $paquete->id }}"
                                @selected(old('paquete_id', $proyecto->paquete_id) == $paquete->id)>
                                {{ $paquete->nombre }} - L {{ number_format($paquete->precio, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700">Descripción</label>
                    <textarea name="descripcion" rows="4"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">{{ old('descripcion', $proyecto->descripcion) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700">Ubicación *</label>
                    <input type="text" name="ubicacion" value="{{ old('ubicacion', $proyecto->ubicacion) }}" required maxlength="255"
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
                    <input type="date" name="fecha_inicio"
                        value="{{ old('fecha_inicio', $proyecto->fecha_inicio?->format('Y-m-d')) }}" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Fecha de finalización</label>
                    <input type="date" name="fecha_fin"
                        value="{{ old('fecha_fin', $proyecto->fecha_fin?->format('Y-m-d')) }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Área (m²)</label>
                    <input type="number" name="area" value="{{ old('area', $proyecto->area) }}" min="0" step="0.01"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Presupuesto (L) *</label>
                    <input type="number" name="presupuesto" value="{{ old('presupuesto', $proyecto->presupuesto) }}" min="0" step="0.01" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Estado *</label>
                    <select name="estado" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#205A3C] focus:ring-[#205A3C]">
                        <option value="pendiente" @selected(old('estado', $proyecto->estado) === 'pendiente')>Pendiente</option>
                        <option value="en_proceso" @selected(old('estado', $proyecto->estado) === 'en_proceso')>En proceso</option>
                        <option value="completado" @selected(old('estado', $proyecto->estado) === 'completado')>Completado</option>
                        <option value="cancelado" @selected(old('estado', $proyecto->estado) === 'cancelado')>Cancelado</option>
                        <option value="publicado" @selected(old('estado', $proyecto->estado) === 'publicado')>Publicado</option>
                        <option value="oculto" @selected(old('estado', $proyecto->estado) === 'oculto')>Oculto</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Cambiar imagen</label>
                    <input type="file" name="imagen" accept="image/*"
                        class="w-full rounded-lg border border-gray-300 p-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-[#205A3C] file:px-3 file:py-2 file:text-white">
                    <p class="mt-1 text-xs text-gray-400">Máximo 5 MB. Déjalo vacío para conservar la imagen actual.</p>
                </div>

                @if($proyecto->imagen)
                    <div class="md:col-span-2">
                        <p class="mb-2 text-sm font-medium text-gray-700">Imagen actual</p>
                        <img src="{{ asset('storage/' . $proyecto->imagen) }}" alt="{{ $proyecto->nombre }}"
                            class="h-40 w-64 rounded-lg object-cover">
                    </div>
                @endif

            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-2 text-lg font-semibold text-gray-800">Servicios del proyecto *</h2>
            <p class="mb-5 text-sm text-gray-500">Selecciona los servicios que forman parte del proyecto.</p>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach($servicios as $servicio)
                    <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-4 transition hover:border-[#205A3C] hover:bg-[#F5F3EB]">
                        <input type="checkbox" name="servicios[]" value="{{ $servicio->id }}"
                            @checked(in_array($servicio->id, old('servicios', $proyecto->servicios->pluck('id')->all())))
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
        </div>

        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('proyectos.index') }}"
                class="rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50">
                Cancelar
            </a>

            <button type="submit"
                class="rounded-lg bg-[#205A3C] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                Guardar cambios
            </button>
        </div>

    </form>
</div>
@endsection
