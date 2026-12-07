@extends('layouts.admin')

@section('contenido')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('usuarios.index') }}" class="text-sm font-semibold text-[#205A3C] hover:underline">
            ← Volver a usuarios
        </a>

        <h1 class="mt-4 text-3xl font-bold text-gray-800">Editar usuario</h1>
        <p class="mt-1 text-sm text-gray-500">Modifica la información de la cuenta seleccionada.</p>
    </div>

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <form method="POST" action="{{ route('usuarios.update', $usuario) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">Nombre completo</label>
                <input type="text" id="name" name="name" value="{{ old('name', $usuario->name) }}"
                       required maxlength="255"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#205A3C] focus:ring-[#205A3C]">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}"
                       required maxlength="255"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#205A3C] focus:ring-[#205A3C]">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="rol" class="mb-2 block text-sm font-semibold text-gray-700">Tipo de usuario</label>
                <select id="rol" name="rol" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#205A3C] focus:ring-[#205A3C]">
                    <option value="admin" @selected(old('rol', $usuario->rol) === 'admin')>Administrador</option>
                    <option value="empleado" @selected(old('rol', $usuario->rol) === 'empleado')>Empleado</option>
                    <option value="cliente" @selected(old('rol', $usuario->rol) === 'cliente')>Cliente</option>
                </select>
                @error('rol')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-lg bg-[#F5F3EB] p-5">
                <h2 class="font-semibold text-gray-800">Cambiar contraseña</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Deja estos campos vacíos para conservar la contraseña actual.
                </p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-gray-700">Nueva contraseña</label>
                        <input type="password" id="password" name="password" minlength="8"
                               autocomplete="new-password" placeholder="Mínimo 8 caracteres"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#205A3C] focus:ring-[#205A3C]">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-gray-700">Confirmar nueva contraseña</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               minlength="8" autocomplete="new-password"
                               placeholder="Repite la nueva contraseña"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#205A3C] focus:ring-[#205A3C]">
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-6 sm:flex-row">
                <a href="{{ route('usuarios.index') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-100">
                    Cancelar
                </a>

                <button type="submit"
                        class="rounded-lg bg-[#205A3C] px-6 py-3 text-sm font-semibold text-white hover:bg-[#2E704B]">
                    Guardar cambios
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
