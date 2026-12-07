<x-app-layout>
    <div class="min-h-screen bg-[#F5F3EB] p-5 sm:p-8">
        <div class="mx-auto max-w-7xl">

            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-3xl font-bold text-[#205A3C]">
                        Gestión de usuarios
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Administra las cuentas del sistema.
                    </p>
                </div>

                <a href="{{ route('usuarios.create') }}"
                   class="rounded-xl bg-[#205A3C] px-6 py-3 text-center font-semibold text-white shadow transition hover:bg-[#2E704B]">
                    + Crear usuario
                </a>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-800">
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
                            @forelse ($usuarios as $usuario)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 font-bold uppercase text-[#205A3C]">
                                                {{ substr($usuario->name, 0, 1) }}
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
                                        @if ($usuario->rol === 'admin')
                                            <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-700">
                                                Administrador
                                            </span>
                                        @elseif ($usuario->rol === 'empleado')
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
                                               class="font-semibold text-[#205A3C] hover:underline">
                                                Ver
                                            </a>

                                            <a href="{{ route('usuarios.edit', $usuario) }}"
                                               class="font-semibold text-blue-600 hover:text-blue-800">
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

                <div class="border-t border-gray-100 p-5">
                    {{ $usuarios->links() }}
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('dashboard') }}"
                   class="text-sm font-semibold text-[#205A3C] hover:underline">
                    ← Volver al dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
