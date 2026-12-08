
<x-app-layout>
    @php
        $rol = auth()->user()->rol;
        $esAdmin = $rol === 'admin';
    @endphp

    <div class="min-h-screen bg-[#F5F3EB]">
        <div class="flex flex-col md:flex-row">

            <aside class="w-full bg-[#205A3C] text-white md:min-h-screen md:w-64">
                <div class="border-b border-white/20 p-6">
                    <h1 class="text-xl font-bold">Dashboard</h1>
                    <p class="mt-1 text-sm text-green-100">
                        Sistema de administración
                    </p>
                </div>

                <nav class="space-y-2 p-4">
                    <a href="{{ route('dashboard') }}" class="block rounded-lg px-4 py-3 transition hover:bg-white/15">
                        Inicio
                    </a>

                    <a href="{{ route('clientes.index') }}" class="block rounded-lg px-4 py-3 transition hover:bg-white/15 {{ request()->routeIs('clientes.*') ? 'bg-white/15 font-semibold' : '' }}">
                        Clientes
                    </a>

                    <a href="{{ route('admin.cotizaciones.index') }}" class="block rounded-lg px-4 py-3 transition hover:bg-white/15 {{ request()->routeIs('admin.cotizaciones.*') ? 'bg-white/15 font-semibold' : '' }}">
                        Cotizaciones
                    </a>

                    <a href="{{ route('servicios.index') }}" class="block rounded-lg px-4 py-3 transition hover:bg-white/15 {{ request()->routeIs('servicios.*') ? 'bg-white/15 font-semibold' : '' }}">
                        Servicios
                    </a>

                    <a href="{{ route('pagos.index') }}" class="block rounded-lg px-4 py-3 transition hover:bg-white/15 {{ request()->routeIs('pagos.*') ? 'bg-white/15 font-semibold' : '' }}">
                        Pagos
                    </a>

                    <a href="{{ route('proyectos.index') }}" class="block rounded-lg px-4 py-3 transition hover:bg-white/15 {{ request()->routeIs('proyectos.*') ? 'bg-white/15 font-semibold' : '' }}">
                        Proyectos
                    </a>

                    <a href="{{ route('equipos.index') }}" class="block rounded-lg px-4 py-3 transition hover:bg-white/15 {{ request()->routeIs('equipos.*') ? 'bg-white/15 font-semibold' : '' }}">
                        🛠️ Herramientas y equipos
                    </a>

                    @if ($esAdmin)
                        <div class="px-4 pb-1 pt-5 text-xs font-bold uppercase tracking-wider text-green-200">
                            Administración
                        </div>

                        <a href="{{ route('categorias.index') }}" class="block rounded-lg px-4 py-3 hover:bg-white/15">
                            Categorías
                        </a>

                        <a href="{{ route('banners.index') }}" class="block rounded-lg px-4 py-3 hover:bg-white/15">
                            Banners
                        </a>

                        <a href="{{ route('paquetes.index') }}" class="block rounded-lg px-4 py-3 transition hover:bg-white/15 {{ request()->routeIs('paquetes.*') ? 'bg-white/15 font-semibold' : '' }}">
                            Paquetes
                        </a>

                        <a href="{{ route('usuarios.index') }}" class="block rounded-lg px-4 py-3 hover:bg-white/15">
                            Gestión de usuarios
                        </a>
                    @endif

                    <div class="border-t border-white/20 pt-4">
                        <a href="{{ route('profile.edit') }}" class="block rounded-lg px-4 py-3 hover:bg-white/15">
                            Mi perfil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full rounded-lg px-4 py-3 text-left hover:bg-white/15">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </nav>
            </aside>

            <main class="min-w-0 flex-1 p-5 sm:p-8 lg:p-10">
                @yield('contenido')
            </main>

        </div>
    </div>
</x-app-layout>
