<x-app-layout>
    <div class="min-h-screen bg-[#F5F3EB] p-5 sm:p-8">
        <div class="mx-auto max-w-4xl">

            <div class="mb-8">
                <a href="{{ route('usuarios.index') }}"
                   class="text-sm font-semibold text-[#205A3C] hover:underline">
                    ← Volver a usuarios
                </a>

                <h1 class="mt-4 text-3xl font-bold text-[#205A3C]">
                    Detalles del usuario
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Información de la cuenta registrada en el sistema.
                </p>
            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                <div class="bg-[#205A3C] p-8 text-white">
                    <div class="flex flex-col items-center gap-4 sm:flex-row">
                        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-white text-3xl font-bold uppercase text-[#205A3C]">
                            {{ substr($usuario->name, 0, 1) }}
                        </div>

                        <div class="text-center sm:text-left">
                            <h2 class="text-2xl font-bold">
                                {{ $usuario->name }}
                            </h2>

                            <p class="mt-1 text-sm text-green-100">
                                {{ $usuario->email }}
                            </p>

                            <div class="mt-3">
                                @if ($usuario->rol === 'admin')
                                    <span class="rounded-full bg-purple-200 px-4 py-1 text-xs font-bold text-purple-900">
                                        Administrador
                                    </span>
                                @elseif ($usuario->rol === 'empleado')
                                    <span class="rounded-full bg-blue-200 px-4 py-1 text-xs font-bold text-blue-900">
                                        Empleado
                                    </span>
                                @else
                                    <span class="rounded-full bg-green-200 px-4 py-1 text-xs font-bold text-green-900">
                                        Cliente
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <h3 class="mb-6 text-lg font-bold text-[#205A3C]">
                        Información de la cuenta
                    </h3>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                        <div class="rounded-xl bg-[#F5F3EB] p-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Identificador
                            </p>
                            <p class="mt-2 text-lg font-bold text-gray-800">
                                #{{ $usuario->getKey() }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#F5F3EB] p-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Nombre completo
                            </p>
                            <p class="mt-2 text-lg font-bold text-gray-800">
                                {{ $usuario->name }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#F5F3EB] p-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Correo electrónico
                            </p>
                            <p class="mt-2 break-all text-base font-semibold text-gray-800">
                                {{ $usuario->email }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#F5F3EB] p-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Rol asignado
                            </p>
                            <p class="mt-2 text-lg font-bold capitalize text-gray-800">
                                {{ $usuario->rol }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#F5F3EB] p-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Fecha de registro
                            </p>
                            <p class="mt-2 text-lg font-bold text-gray-800">
                                {{ $usuario->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#F5F3EB] p-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Correo verificado
                            </p>
                            <p class="mt-2 text-lg font-bold text-gray-800">
                                {{ $usuario->email_verified_at ? 'Sí' : 'No' }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">
                        <a href="{{ route('usuarios.index') }}"
                           class="rounded-xl border border-gray-300 px-6 py-3 text-center font-semibold text-gray-600 transition hover:bg-gray-50">
                            Volver
                        </a>

                        <a href="{{ route('usuarios.edit', $usuario) }}"
                           class="rounded-xl bg-[#205A3C] px-6 py-3 text-center font-semibold text-white shadow transition hover:bg-[#2E704B]">
                            Editar usuario
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
