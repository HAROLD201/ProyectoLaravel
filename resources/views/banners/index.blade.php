@extends('layouts.admin')

@section('contenido')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Gestión de banners</h1>
            <p class="mt-1 text-sm text-gray-500">
                Administra las imágenes y banners de la página principal.
            </p>
        </div>

        <a href="{{ route('banners.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-[#205A3C] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2E704B]">
            + Nuevo banner
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-6 py-5">
            <h2 class="text-lg font-semibold text-gray-800">Banners registrados</h2>
            <p class="mt-1 text-sm text-gray-500">
                Listado de banners disponibles en el sistema.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F5F3EB] text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Imagen</th>
                        <th class="px-6 py-4 font-semibold">Título</th>
                        <th class="px-6 py-4 font-semibold">Orden</th>
                        <th class="px-6 py-4 font-semibold">Estado</th>
                        <th class="px-6 py-4 text-center font-semibold">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($banners as $banner)
                        <tr class="transition hover:bg-gray-50">

                            <td class="px-6 py-4">
                                <img src="{{ asset('storage/' . $banner->imagen) }}"
                                     alt="{{ $banner->titulo }}"
                                     class="h-16 w-28 rounded-lg border border-gray-200 object-cover">
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $banner->titulo }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $banner->orden }}
                            </td>

                            <td class="px-6 py-4">
                                @if($banner->activo)
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Activo
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Inactivo
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-3">

                                    <a href="{{ route('banners.show', $banner) }}"
                                       class="font-medium text-blue-600 hover:text-blue-800">
                                        Ver
                                    </a>

                                    <a href="{{ route('banners.edit', $banner) }}"
                                       class="font-medium text-[#205A3C] hover:text-[#2E704B]">
                                        Editar
                                    </a>

                                    <form action="{{ route('banners.destroy', $banner) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este banner?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="font-medium text-red-600 hover:text-red-800">
                                            Eliminar
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <p class="font-semibold text-gray-600">
                                    No hay banners registrados.
                                </p>
                                <p class="mt-1 text-sm text-gray-400">
                                    Registra un banner para mostrarlo en la página principal.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 px-6 py-4">
            {{ $banners->links() }}
        </div>

    </div>
</div>
@endsection
