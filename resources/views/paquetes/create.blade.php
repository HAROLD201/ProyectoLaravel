@extends('layouts.admin')

@section('contenido')

<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <a href="{{ route('paquetes.index') }}" class="text-sm text-[#205A3C] hover:underline">
            ← Volver a paquetes
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">Registrar paquete</h1>
        <p class="text-sm text-gray-500 mt-1">Completa la información y selecciona los servicios incluidos.</p>
    </div>

    @if($errors->any())
        <div class="p-4 bg-red-100 text-red-700 rounded-xl">
            <p class="font-semibold mb-2">Revisa los siguientes errores:</p>
            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('paquetes.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre del paquete *</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}"
                       placeholder="Ej. Jardín completo"
                       class="w-full rounded-xl border-gray-300 focus:border-green-700 focus:ring-green-700"
                       required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Precio (L) *</label>
                <input type="number" name="precio" value="{{ old('precio') }}"
                       min="0" step="0.01" placeholder="0.00"
                       class="w-full rounded-xl border-gray-300 focus:border-green-700 focus:ring-green-700"
                       required>
            </div>

        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Descripción</label>
            <textarea name="descripcion" rows="4"
                      placeholder="Describe qué incluye este paquete..."
                      class="w-full rounded-xl border-gray-300 focus:border-green-700 focus:ring-green-700">{{ old('descripcion') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Imagen del paquete</label>
            <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp"
                   class="w-full rounded-xl border border-gray-300 p-2">
            <p class="text-xs text-gray-500 mt-1">Formatos permitidos: JPG, PNG y WEBP. Máximo 2 MB.</p>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Estado *</label>
            <select name="estado"
                    class="w-full rounded-xl border-gray-300 focus:border-green-700 focus:ring-green-700"
                    required>
                <option value="activo" {{ old('estado', 'activo') == 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="inactivo" {{ old('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <div class="border-t border-gray-100 pt-6">

            <div class="mb-4">
                <h2 class="text-lg font-bold text-gray-800">Servicios incluidos</h2>
                <p class="text-sm text-gray-500">Selecciona uno o varios servicios para este paquete.</p>
            </div>

            @if($servicios->isEmpty())
                <div class="p-5 bg-amber-50 text-amber-800 rounded-xl">
                    No hay servicios activos disponibles. Registra o activa un servicio antes de crear un paquete.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($servicios as $servicio)
                        <label class="flex items-start gap-3 p-4 border border-gray-200 rounded-xl hover:border-green-600 hover:bg-green-50 cursor-pointer transition">
                            <input type="checkbox" name="servicios[]" value="{{ $servicio->id }}"
                                   {{ in_array($servicio->id, old('servicios', [])) ? 'checked' : '' }}
                                   class="mt-1 rounded border-gray-300 text-green-700 focus:ring-green-700">

                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $servicio->nombre }}</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ Str::limit($servicio->descripcion, 75) }}
                                </p>
                                <p class="text-sm font-semibold text-[#205A3C] mt-2">
                                    L {{ number_format($servicio->precio, 2) }}
                                </p>
                            </div>
                        </label>
                    @endforeach
                </div>
            @endif

        </div>

        <div class="flex flex-col sm:flex-row justify-end gap-3 border-t border-gray-100 pt-6">

            <a href="{{ route('paquetes.index') }}"
               class="px-6 py-3 text-center bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 font-semibold">
                Cancelar
            </a>

            <button type="submit" {{ $servicios->isEmpty() ? 'disabled' : '' }}
                    class="px-6 py-3 bg-[#205A3C] text-white rounded-xl hover:bg-[#2E704B] font-semibold disabled:opacity-50 disabled:cursor-not-allowed">
                Guardar paquete
            </button>

        </div>

    </form>

</div>

@endsection
