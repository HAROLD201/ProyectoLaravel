@extends('layouts.admin')

@section('contenido')
<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Gestión de usuarios</h1>
            <p class="mt-1 text-sm text-gray-500">
                Administra las cuentas y permisos del sistema.
            </p>
        </div>

        <a href="{{ route('usuarios.create') }}"
           class="rounded-lg bg-[#205A3C] px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#2E704B]">
            + Crear usuario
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
            <h2 class="text-lg font-semibold text-gray-800">
                Usuarios registrados
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Total: {{ $usuarios->total() }} usuarios
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F5F3EB] text-xs uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-6 py-4">Usuario</th>
                        <th class="px-6 py-4">Correo electrónico</th>
                        <th class="px-6 py-4">Rol</th>
                        <th class="px-6 py-4">Registro</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($usuarios as $usuario)
                        <tr class="transition hover:bg-gray-50">

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 font-bold uppercase text-[#205A3C]">
                                        {{ strtoupper(substr($usuario->name, 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-gray-800">
                                        {{ $usuario->name }}
                                    </span>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                {{ $usuario->email }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                @if($usuario->rol === 'admin')
                                    <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-700">
                                        Administrador
                                    </span>
                                @elseif($usuario->rol === 'empleado')
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        Empleado
                                    </span>
                                @else
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Cliente
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                {{ $usuario->created_at?->format('d/m/Y') }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center justify-center gap-3">

                                    <a href="{{ route('usuarios.show', $usuario) }}"
                                       class="font-semibold text-blue-600 hover:text-blue-800">
                                        Ver
                                    </a>

                                    <a href="{{ route('usuarios.edit', $usuario) }}"
                                       class="font-semibold text-[#205A3C] hover:text-[#2E704B]">
                                        Editar
                                    </a>

                                    <form method="POST"
                                          action="{{ route('usuarios.destroy', $usuario) }}"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="font-semibold text-red-600 hover:text-red-800">
                                            Eliminar
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                No hay usuarios registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 px-6 py-4">
            {{ $usuarios->links() }}
        </div>

    </div>
</div>
@endsection
