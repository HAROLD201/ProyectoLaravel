@extends('layouts.admin')

@section('contenido')

<div class="mx-auto max-w-4xl space-y-6">

    <div>
        <a href="{{ route('categorias.index') }}"
           class="text-sm font-semibold text-[#205A3C] hover:text-[#2E704B]">
            ← Volver a categorías
        </a>

        <h1 class="mt-3 text-3xl font-bold text-[#205A3C]">
            Registrar categoría
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Completa la información para crear una nueva categoría.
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

        <form action="{{ route('categorias.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf

            <div>
                <label for="nombre" class="mb-2 block text-sm font-semibold text-gray-700">
                    Nombre de la categoría *
                </label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    maxlength="100"
                    required
                    placeholder="Ej. Mantenimiento de jardines"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">

                @error('nombre')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="descripcion" class="mb-2 block text-sm font-semibold text-gray-700">
                    Descripción
                </label>

                <textarea
                    id="descripcion"
                    name="descripcion"
                    rows="5"
                    placeholder="Describe brevemente esta categoría..."
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#205A3C] focus:outline-none focus:ring-2 focus:ring-[#205A3C]/20">{{ old('descripcion') }}</textarea>

                @error('descripcion')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="imagen" class="mb-2 block text-sm font-semibold text-gray-700">
                    Imagen de la categoría
                </label>

                <input
                    type="file"
                    id="imagen"
                    name="imagen"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-[#EDF3EA] file:px-4 file:py-2 file:font-semibold file:text-[#205A3C]">

                <p class="mt-2 text-xs text-gray-500">
                    Formatos permitidos: JPG, JPEG, PNG y WEBP. Tamaño máximo: 2 MB.
                </p>

                @error('imagen')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-5 sm:flex-row">

                <a href="{{ route('categorias.index') }}"
                   class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                    Cancelar
                </a>

                <button type="submit"
                        class="rounded-xl bg-[#205A3C] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B]">
                    Guardar categoría
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
