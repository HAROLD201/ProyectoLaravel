@extends('layouts.admin')

@section('contenido')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('equipos.index') }}"
           class="text-sm font-semibold text-[#205A3C] hover:underline">
            ← Volver a equipos
        </a>

        <h1 class="mt-4 text-3xl font-bold text-gray-800">
            Editar herramienta o equipo
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Actualiza la información de {{ $equipo->nombre }}.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        @if($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('equipos.update', $equipo) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nombre" class="mb-2 block text-sm font-semibold text-gray-700">
                    Nombre del equipo *
                </label>
                <input type="text" id="nombre" name="nombre"
                       value="{{ old('nombre', $equipo->nombre) }}"
                       required maxlength="150"
                       class="w-full rounded-lg border-gray-300 focus:border-[#205A3C] focus:ring-[#205A3C]">
                @error('nombre')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="categoria" class="mb-2 block text-sm font-semibold text-gray-700">
                    Categoría *
                </label>
                <select id="categoria" name="categoria" required
                        class="w-full rounded-lg border-gray-300 focus:border-[#205A3C] focus:ring-[#205A3C]">
                    @foreach(['Maquinaria', 'Herramientas manuales', 'Herramientas eléctricas', 'Riego', 'Fumigación', 'Protección', 'Otros'] as $categoria)
                        <option value="{{ $categoria }}"
                            @selected(old('categoria', $equipo->categoria) == $categoria)>
                            {{ $categoria }}
                        </option>
                    @endforeach
                </select>
                @error('categoria')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="descripcion" class="mb-2 block text-sm font-semibold text-gray-700">
                    Descripción
                </label>
                <textarea id="descripcion" name="descripcion" rows="4"
                          class="w-full rounded-lg border-gray-300 focus:border-[#205A3C] focus:ring-[#205A3C]">{{ old('descripcion', $equipo->descripcion) }}</textarea>
                @error('descripcion')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="cantidad_total" class="mb-2 block text-sm font-semibold text-gray-700">
                        Cantidad total *
                    </label>
                    <input type="number" id="cantidad_total" name="cantidad_total"
                           value="{{ old('cantidad_total', $equipo->cantidad_total) }}"
                           required min="0"
                           class="w-full rounded-lg border-gray-300 focus:border-[#205A3C] focus:ring-[#205A3C]">
                    @error('cantidad_total')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cantidad_disponible" class="mb-2 block text-sm font-semibold text-gray-700">
                        Cantidad disponible *
                    </label>
                    <input type="number" id="cantidad_disponible" name="cantidad_disponible"
                           value="{{ old('cantidad_disponible', $equipo->cantidad_disponible) }}"
                           required min="0"
                           class="w-full rounded-lg border-gray-300 focus:border-[#205A3C] focus:ring-[#205A3C]">
                    @error('cantidad_disponible')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="precio_alquiler" class="mb-2 block text-sm font-semibold text-gray-700">
                    Precio de alquiler (L) *
                </label>
                <input type="number" id="precio_alquiler" name="precio_alquiler"
                       value="{{ old('precio_alquiler', $equipo->precio_alquiler) }}"
                       required min="0" step="0.01"
                       class="w-full rounded-lg border-gray-300 focus:border-[#205A3C] focus:ring-[#205A3C]">
                @error('precio_alquiler')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="estado" class="mb-2 block text-sm font-semibold text-gray-700">
                    Estado *
                </label>
                <select id="estado" name="estado" required
                        class="w-full rounded-lg border-gray-300 focus:border-[#205A3C] focus:ring-[#205A3C]">
                    <option value="Activo" @selected(old('estado', $equipo->estado) == 'Activo')>
                        Activo
                    </option>
                    <option value="Inactivo" @selected(old('estado', $equipo->estado) == 'Inactivo')>
                        Inactivo
                    </option>
                </select>
                @error('estado')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('equipos.index') }}"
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
</div>
@endsection
