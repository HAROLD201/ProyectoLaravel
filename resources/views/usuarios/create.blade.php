<x-app-layout>
    <div class="min-h-screen bg-[#F5F3EB] p-5 sm:p-8">
        <div class="mx-auto max-w-3xl">

            <div class="mb-8">
                <a href="{{ route('usuarios.index') }}"
                   class="text-sm font-semibold text-[#205A3C] hover:underline">
                    ← Volver a usuarios
                </a>

                <h1 class="mt-4 text-3xl font-bold text-[#205A3C]">
                    Crear nuevo usuario
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Registra una nueva cuenta para el sistema.
                </p>
            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">

                <form method="POST" action="{{ route('usuarios.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
                            Nombre completo
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            maxlength="255"
                            placeholder="Ingresa el nombre completo"
                            class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-[#205A3C] focus:ring-[#205A3C]"
                        >

                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            maxlength="255"
                            placeholder="correo@ejemplo.com"
                            class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-[#205A3C] focus:ring-[#205A3C]"
                        >

                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="rol" class="mb-2 block text-sm font-semibold text-gray-700">
                            Tipo de usuario
                        </label>

                        <select
                            id="rol"
                            name="rol"
                            required
                            class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-[#205A3C] focus:ring-[#205A3C]"
                        >
                            <option value="">Selecciona un rol</option>
                            <option value="admin" @selected(old('rol') === 'admin')>Administrador</option>
                            <option value="empleado" @selected(old('rol') === 'empleado')>Empleado</option>
                            <option value="cliente" @selected(old('rol') === 'cliente')>Cliente</option>
                        </select>

                        @error('rol')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-gray-700">
                            Contraseña
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            minlength="8"
                            placeholder="Mínimo 8 caracteres"
                            class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-[#205A3C] focus:ring-[#205A3C]"
                        >

                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-gray-700">
                            Confirmar contraseña
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            minlength="8"
                            placeholder="Repite la contraseña"
                            class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-[#205A3C] focus:ring-[#205A3C]"
                        >
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">
                        <a href="{{ route('usuarios.index') }}"
                           class="rounded-xl border border-gray-300 px-6 py-3 text-center font-semibold text-gray-600 transition hover:bg-gray-50">
                            Cancelar
                        </a>

                        <button
                            type="submit"
                            class="rounded-xl bg-[#205A3C] px-6 py-3 font-semibold text-white shadow transition hover:bg-[#2E704B]"
                        >
                            Crear usuario
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
