@extends('layouts.admin')

@section('contenido')

<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <a href="{{ route('paquetes.index') }}" class="text-sm text-[#205A3C] hover:underline">
                ← Volver a paquetes
            </a>

            <h1 class="text-2xl font-bold text-gray-800 mt-3">Detalles del paquete</h1>
            <p class="text-sm text-gray-500 mt-1">Información completa del paquete y sus servicios.</p>
        </div>

        <a href="{{ route('paquetes.edit', $paquete) }}"
           class="px-5 py-3 bg-[#205A3C] text-white rounded-xl hover:bg-[#2E704B] text-center font-semibold">
            Editar paquete
        </a>

    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        @if($paquete->imagen)
            <img src="{{ asset('storage/'.$paquete->imagen) }}"
                 alt="{{ $paquete->nombre }}"
                 class="w-full h-64 object-cover">
        @else
            <div class="w-full h-48 bg-[#F5F3EB] flex items-center justify-center">
                <span class="text-7xl">🌿</span>
            </div>
        @endif

        <div class="p-6 space-y-6">

            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

                <div>
                    <h2 class="text-2xl font-bold text-gray-800">{{ $paquete->nombre }}</h2>

                    <p class="text-gray-500 mt-2">
                        {{ $paquete->descripcion ?: 'Sin descripción registrada.' }}
                    </p>
                </div>

                <div>
                    @if($paquete->estado == 'activo')
                        <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                            Activo
                        </span>
                    @else
                        <span class="px-4 py-2 bg-red-100 text-red-800 rounded-full text-sm font-semibold">
                            Inactivo
                        </span>
                    @endif
                </div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="p-5 bg-[#F5F3EB] rounded-xl">
                    <p class="text-sm text-gray-500">Precio del paquete</p>
                    <p class="text-2xl font-bold text-[#205A3C] mt-2">
                        L {{ number_format($paquete->precio, 2) }}
                    </p>
                </div>

                <div class="p-5 bg-[#F5F3EB] rounded-xl">
                    <p class="text-sm text-gray-500">Servicios incluidos</p>
                    <p class="text-2xl font-bold text-gray-800 mt-2">
                        {{ $paquete->servicios->count() }}
                    </p>
                </div>

                <div class="p-5 bg-[#F5F3EB] rounded-xl">
                    <p class="text-sm text-gray-500">Fecha de registro</p>
                    <p class="text-lg font-bold text-gray-800 mt-2">
                        {{ $paquete->created_at->format('d/m/Y') }}
                    </p>
                </div>

            </div>

            <div class="border-t border-gray-100 pt-6">

                <h3 class="text-lg font-bold text-gray-800 mb-4">Servicios incluidos en el paquete</h3>

                @forelse($paquete->servicios as $servicio)

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 border border-gray-200 rounded-xl mb-3">

                        <div>
                            <p class="font-semibold text-gray-800">{{ $servicio->nombre }}</p>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $servicio->descripcion ?: 'Sin descripción.' }}
                            </p>
                        </div>

                        <p class="font-semibold text-[#205A3C] whitespace-nowrap">
                            L {{ number_format($servicio->precio, 2) }}
                        </p>

                    </div>

                @empty

                    <div class="p-6 bg-gray-50 rounded-xl text-center text-gray-500">
                        Este paquete todavía no tiene servicios asociados.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

    <div class="flex justify-end">
        <a href="{{ route('paquetes.index') }}"
           class="px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 font-semibold">
            Volver al listado
        </a>
    </div>

</div>

@endsection
