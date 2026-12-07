<nav x-data="{ open: false }" class="border-b border-white/10 bg-[#205A3C] shadow-md">
    <div class="mx-auto max-w-full px-5 sm:px-8">
        <div class="flex h-20 items-center justify-between">

            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-jardineria.png') }}"
                         alt="Jardinería Alden Paz"
                         class="h-12 w-12 rounded-full object-cover">

                    <div>
                        <h1 class="text-lg font-bold tracking-wide text-white">
                            Jardinería Alden Paz
                        </h1>
                        <p class="text-xs text-green-100">
                            Sistema de administración
                        </p>
                    </div>
                </a>
            </div>

            <div class="hidden items-center gap-6 sm:flex">

                <a href="{{ route('landing') }}"
                   class="rounded-lg px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">
                    Página principal
                </a>

                <span class="text-sm text-green-100">
                    Bienvenido, {{ Auth::user()->name }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-3 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20 focus:outline-none">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#F5F3EB] font-bold uppercase text-[#205A3C]">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>

                            <span>{{ Auth::user()->name }}</span>

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-gray-100 px-4 py-3">
                            <p class="font-semibold text-gray-800">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <x-dropdown-link :href="route('landing')">
                            Página principal
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('profile.edit')">
                            Mi perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-gray-700 transition hover:bg-gray-100">
                                Cerrar sesión
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="rounded-lg p-2 text-white transition hover:bg-white/15">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <div x-show="open" x-transition class="border-t border-white/10 px-5 pb-5 pt-3 sm:hidden">
        <div class="mb-4">
            <p class="font-semibold text-white">{{ Auth::user()->name }}</p>
            <p class="text-sm text-green-100">{{ Auth::user()->email }}</p>
        </div>

        <a href="{{ route('landing') }}"
           class="block rounded-lg px-4 py-3 text-sm text-white transition hover:bg-white/15">
            Página principal
        </a>

        <a href="{{ route('profile.edit') }}"
           class="block rounded-lg px-4 py-3 text-sm text-white transition hover:bg-white/15">
            Mi perfil
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full rounded-lg px-4 py-3 text-left text-sm text-white transition hover:bg-white/15">
                Cerrar sesión
            </button>
        </form>
    </div>
</nav>
