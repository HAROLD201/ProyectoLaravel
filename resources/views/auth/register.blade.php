
<x-guest-layout>

    <div class="mb-7">
        <p class="text-sm font-semibold tracking-widest text-[#2E704B] uppercase mb-3">
            Jardinería Alden Paz
        </p>

        <h2 class="text-3xl sm:text-4xl font-bold font-serif text-[#205A3C]">
            Crea tu cuenta
        </h2>

        <p class="text-gray-500 mt-3">
            Regístrate para disfrutar de nuestros servicios.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" value="Nombre completo" class="text-gray-700 font-medium"/>

            <x-text-input
                id="name"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-[#2E704B] focus:ring-[#2E704B] py-3"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Ingresa tu nombre"
            />

            <x-input-error :messages="$errors->get('name')" class="mt-2"/>
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Correo electrónico" class="text-gray-700 font-medium"/>

            <x-text-input
                id="email"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-[#2E704B] focus:ring-[#2E704B] py-3"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="ejemplo@correo.com"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Contraseña" class="text-gray-700 font-medium"/>

            <x-text-input
                id="password"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-[#2E704B] focus:ring-[#2E704B] py-3"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Crea una contraseña"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2"/>
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirmar contraseña" class="text-gray-700 font-medium"/>

            <x-text-input
                id="password_confirmation"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-[#2E704B] focus:ring-[#2E704B] py-3"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Repite tu contraseña"
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>
        </div>

        <button
            type="submit"
            class="w-full mt-7 py-3.5 rounded-xl bg-[#205A3C] hover:bg-[#17472E] text-white font-semibold transition duration-200 shadow-md"
        >
            Crear cuenta
        </button>

    </form>

    <div class="mt-7 text-center border-t border-gray-200 pt-6">
        <p class="text-sm text-gray-600">
            ¿Ya tienes una cuenta?

            <a
                href="{{ route('login') }}"
                class="font-semibold text-[#205A3C] hover:text-[#2E704B]"
            >
                Inicia sesión
            </a>
        </p>
    </div>

    <div class="mt-5 text-center">
        <a href="{{ route('landing') }}" class="text-sm text-gray-500 hover:text-[#205A3C]">
            ← Volver a la página principal
        </a>
    </div>

</x-guest-layout>
