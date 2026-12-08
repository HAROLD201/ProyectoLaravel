
<x-guest-layout>

    <div class="mb-8">
        <p class="text-sm font-semibold tracking-widest text-[#2E704B] uppercase mb-3">
            Jardinería Alden Paz
        </p>

        <h2 class="text-3xl sm:text-4xl font-bold font-serif text-[#205A3C]">
            Bienvenido de nuevo
        </h2>

        <p class="text-gray-500 mt-3">
            Inicia sesión para acceder a tu cuenta.
        </p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Correo electrónico" class="text-gray-700 font-medium"/>

            <x-text-input
                id="email"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-[#2E704B] focus:ring-[#2E704B] py-3"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="ejemplo@correo.com"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>

        <div class="mt-5">
            <x-input-label for="password" value="Contraseña" class="text-gray-700 font-medium"/>

            <x-text-input
                id="password"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-[#2E704B] focus:ring-[#2E704B] py-3"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Ingresa tu contraseña"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2"/>
        </div>

        <div class="flex items-center justify-between mt-5">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-gray-300 text-[#205A3C] focus:ring-[#2E704B]"
                    name="remember"
                >

                <span class="text-sm text-gray-600">
                    Recordarme
                </span>
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-sm text-[#2E704B] hover:text-[#205A3C] font-medium"
                >
                    ¿Olvidaste tu contraseña?
                </a>
            @endif
        </div>

        <button
            type="submit"
            class="w-full mt-7 py-3.5 rounded-xl bg-[#205A3C] hover:bg-[#17472E] text-white font-semibold transition duration-200 shadow-md"
        >
            Iniciar sesión
        </button>

    </form>

    <div class="mt-8 text-center border-t border-gray-200 pt-6">
        <p class="text-sm text-gray-600">
            ¿Todavía no tienes una cuenta?

            <a
                href="{{ route('register') }}"
                class="font-semibold text-[#205A3C] hover:text-[#2E704B]"
            >
                Regístrate aquí
            </a>
        </p>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('landing') }}" class="text-sm text-gray-500 hover:text-[#205A3C]">
            ← Volver a la página principal
        </a>
    </div>

</x-guest-layout>
