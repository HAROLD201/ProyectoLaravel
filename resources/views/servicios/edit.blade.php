@extends('layouts.admin')

@section('contenido')

<div class="space-y-6">

    <div>
        <a href="{{ route('servicios.index') }}"
           class="text-sm font-semibold text-[#205A3C] hover:text-[#2E704B]">
            ← Volver a servicios
        </a>

        <h1 class="mt-3 text-3xl font-bold text-[#205A3C]">
            Editar servicio
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Modifica la información de {{ $servicio->nombre }}.
        </p>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl border border-[#E2DED0] bg-white p-6 shadow-sm">

        <form action="{{ route('servicios.update', $servicio) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                <div>
                    <label for="nombre" class="mb-2 block text-sm font-semibold text-gray-700">
                        Nombre del servicio *
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="{{ old('nombre', $servicio->nombre) }}"
                        maxlength="150"
                        required
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">
                </div>

                <div>
                    <label for="categoria_id" class="mb-2 block text-sm font-semibold text-gray-700">
                        Categoría *
                    </label>

                    <select
                        id="categoria_id"
                        name="categoria_id"
                        required
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">

                        <option value="">Selecciona una categoría</option>

                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}"
                                {{ old('categoria_id', $servicio->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label for="precio" class="mb-2 block text-sm font-semibold text-gray-700">
                        Precio base (L.) *
                    </label>

                    <input
                        type="number"
                        id="precio"
                        name="precio"
                        value="{{ old('precio', $servicio->precio) }}"
                        min="0"
                        step="0.01"
                        required
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">
                </div>

                <div>
                    <label for="duracion_estimada" class="mb-2 block text-sm font-semibold text-gray-700">
                        Duración estimada (minutos) *
                    </label>

                    <input
                        type="number"
                        id="duracion_estimada"
                        name="duracion_estimada"
                        value="{{ old('duracion_estimada', $servicio->duracion_estimada) }}"
                        min="1"
                        required
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">
                </div>

                <div class="md:col-span-2">
                    <label for="descripcion" class="mb-2 block text-sm font-semibold text-gray-700">
                        Descripción
                    </label>

                    <textarea
                        id="descripcion"
                        name="descripcion"
                        rows="4"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">{{ old('descripcion', $servicio->descripcion) }}</textarea>
                </div>

                <div>
                    <label for="imagen" class="mb-2 block text-sm font-semibold text-gray-700">
                        Cambiar imagen
                    </label>

                    <input
                        type="file"
                        id="imagen"
                        name="imagen"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-[#EDF3EA] file:px-3 file:py-2 file:font-semibold file:text-[#205A3C]">

                    <p class="mt-2 text-xs text-gray-500">
                        Formatos: JPG, JPEG, PNG o WEBP. Máximo 2 MB.
                    </p>

                    @if ($servicio->imagen)
                        <div class="mt-4">
                            <p class="mb-2 text-sm font-semibold text-gray-700">
                                Imagen actual
                            </p>

                            <img
                                src="{{ asset('storage/' . $servicio->imagen) }}"
                                alt="{{ $servicio->nombre }}"
                                class="h-32 w-32 rounded-xl object-cover">
                        </div>
                    @endif
                </div>

                <div>
                    <label for="estado" class="mb-2 block text-sm font-semibold text-gray-700">
                        Estado *
                    </label>

                    <select
                        id="estado"
                        name="estado"
                        required
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">

                        <option value="activo" {{ old('estado', $servicio->estado) === 'activo' ? 'selected' : '' }}>
                            Activo
                        </option>

                        <option value="inactivo" {{ old('estado', $servicio->estado) === 'inactivo' ? 'selected' : '' }}>
                            Inactivo
                        </option>

                    </select>
                </div>

            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-6 sm:flex-row">

                <a href="{{ route('servicios.index') }}"
                   class="rounded-xl border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-[#205A3C] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                    Actualizar servicio
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
