@extends('layouts.admin')

@section('contenido')

<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <a href="{{ route('paquetes.index') }}" class="text-sm text-[#205A3C] hover:underline">
            ← Volver a paquetes
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">Editar paquete</h1>
        <p class="text-sm text-gray-500 mt-1">Modifica la información y los servicios incluidos.</p>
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

    <form action="{{ route('paquetes.update', $paquete) }}" method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre del paquete *</label>
                <input type="text" name="nombre"
                       value="{{ old('nombre', $paquete->nombre) }}"
                       class="w-full rounded-xl border-gray-300 focus:border-green-700 focus:ring-green-700"
                       required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Precio (L) *</label>
                <input type="number" name="precio"
                       value="{{ old('precio', $paquete->precio) }}"
                       min="0" step="0.01"
                       class="w-full rounded-xl border-gray-300 focus:border-green-700 focus:ring-green-700"
                       required>
            </div>

        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Descripción</label>
            <textarea name="descripcion" rows="4"
                      class="w-full rounded-xl border-gray-300 focus:border-green-700 focus:ring-green-700">{{ old('descripcion', $paquete->descripcion) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Imagen actual</label>

            @if($paquete->imagen)
                <img src="{{ asset('storage/'.$paquete->imagen) }}"
                     class="w-36 h-36 object-cover rounded-xl mb-3">
            @else
                <p class="text-sm text-gray-500 mb-3">Este paquete no tiene imagen.</p>
            @endif

            <label class="block text-sm font-semibold text-gray-700 mb-2">Cambiar imagen</label>
            <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp"
                   class="w-full rounded-xl border border-gray-300 p-2">
            <p class="text-xs text-gray-500 mt-1">JPG, PNG o WEBP. Máximo 2 MB.</p>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Estado *</label>
            <select name="estado"
                    class="w-full rounded-xl border-gray-300 focus:border-green-700 focus:ring-green-700"
                    required>
                <option value="activo" {{ old('estado', $paquete->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="inactivo" {{ old('estado', $paquete->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <div class="border-t border-gray-100 pt-6">

            <div class="mb-4">
                <h2 class="text-lg font-bold text-gray-800">Servicios incluidos</h2>
                <p class="text-sm text-gray-500">Marca los servicios que formarán parte de este paquete.</p>
            </div>

            @if($servicios->isEmpty())
                <div class="p-5 bg-amber-50 text-amber-800 rounded-xl">
                    No hay servicios registrados.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($servicios as $servicio)
                        <label class="flex items-start gap-3 p-4 border border-gray-200 rounded-xl hover:border-green-600 hover:bg-green-50 cursor-pointer transition">

                            <input type="checkbox" name="servicios[]" value="{{ $servicio->id }}"
                                   {{ in_array($servicio->id, old('servicios', $paquete->servicios->pluck('id')->toArray())) ? 'checked' : '' }}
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
                Actualizar paquete
            </button>

        </div>

    </form>

</div>

@endsection
