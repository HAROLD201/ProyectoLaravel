@extends('layouts.admin')

@section('contenido')
<div class="mx-auto max-w-4xl space-y-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">Registrar nuevo banner</h1>
        <p class="mt-1 text-sm text-gray-500">
            Completa los datos para agregar un banner a la página principal.
        </p>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Hay errores en el formulario:</p>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="titulo" class="mb-2 block text-sm font-semibold text-gray-700">
                    Título del banner
                </label>
                <input
                    type="text"
                    name="titulo"
                    id="titulo"
                    value="{{ old('titulo') }}"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:ring-[#205A3C]"
                    placeholder="Ej. Transforma tu jardín"
                >
                @error('titulo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="descripcion" class="mb-2 block text-sm font-semibold text-gray-700">
                    Descripción
                </label>
                <textarea
                    name="descripcion"
                    id="descripcion"
                    rows="4"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:ring-[#205A3C]"
                    placeholder="Describe el contenido del banner..."
                >{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="imagen" class="mb-2 block text-sm font-semibold text-gray-700">
                    Imagen del banner
                </label>
                <input
                    type="file"
                    name="imagen"
                    id="imagen"
                    accept="image/jpeg,image/png,image/webp"
                    required
                    class="w-full rounded-lg border border-gray-300 p-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-[#205A3C] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-[#2E704B]"
                >
                <p class="mt-2 text-xs text-gray-500">
                    Formatos permitidos: JPG, JPEG, PNG o WEBP. Tamaño máximo: 2 MB.
                </p>
                @error('imagen')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="enlace" class="mb-2 block text-sm font-semibold text-gray-700">
                    Enlace del botón (opcional)
                </label>
                <input
                    type="text"
                    name="enlace"
                    id="enlace"
                    value="{{ old('enlace') }}"
                    placeholder="#contacto"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:ring-[#205A3C]"
                >
                @error('enlace')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <label for="orden" class="mb-2 block text-sm font-semibold text-gray-700">
                        Orden de aparición
                    </label>
                    <input
                        type="number"
                        name="orden"
                        id="orden"
                        value="{{ old('orden', 0) }}"
                        min="0"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:ring-[#205A3C]"
                    >
                    @error('orden')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="activo" class="mb-2 block text-sm font-semibold text-gray-700">
                        Estado
                    </label>
                    <select
                        name="activo"
                        id="activo"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:ring-[#205A3C]"
                    >
                        <option value="1" {{ old('activo', '1') == '1' ? 'selected' : '' }}>
                            Activo
                        </option>
                        <option value="0" {{ old('activo') == '0' ? 'selected' : '' }}>
                            Inactivo
                        </option>
                    </select>
                    @error('activo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-6 sm:flex-row">
                <a
                    href="{{ route('banners.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-100"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-[#205A3C] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B]"
                >
                    Guardar banner
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
