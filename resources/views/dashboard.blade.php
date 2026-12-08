<x-app-layout>
    @php
        $rol = auth()->user()->rol;
        $esAdmin = $rol === 'admin';
    @endphp

    <div class="min-h-screen bg-[#F5F3EB]">
        <div class="flex flex-col md:flex-row">

            <aside class="w-full bg-[#205A3C] text-white md:min-h-screen md:w-64">
                <div class="border-b border-white/20 p-6">
                    <h1 class="text-xl font-bold">Alden Paz</h1>
                    <p class="mt-1 text-sm text-green-100">
                        Sistema de administración
                    </p>
                </div>

                <nav class="space-y-2 p-4">
                    <a href="{{ route('dashboard') }}" class="block rounded-lg bg-white/15 px-4 py-3 font-semibold">
                        Inicio
                    </a>

                    <a href="{{ route('clientes.index') }}" class="block rounded-lg px-4 py-3 transition hover:bg-white/15">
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

                        <a href="{{ route('categorias.index') }}"
                           class="block rounded-lg px-4 py-3 transition hover:bg-white/15">
                            Categorías
                        </a>

                        <a href="{{ route('banners.index') }}"
                           class="block rounded-lg px-4 py-3 transition hover:bg-white/15">
                            Banners
                        </a>

                        <a href="{{ route('paquetes.index') }}"
                           class="block rounded-lg px-4 py-3 transition hover:bg-white/15 {{ request()->routeIs('paquetes.*') ? 'bg-white/15 font-semibold' : '' }}">
                            Paquetes
                        </a>

                        <a href="{{ route('usuarios.index') }}"
                           class="block rounded-lg px-4 py-3 transition hover:bg-white/15">
                            Gestión de usuarios
                        </a>
                    @endif

                    <div class="border-t border-white/20 pt-4">
                        <a href="{{ route('profile.edit') }}"
                           class="block rounded-lg px-4 py-3 transition hover:bg-white/15">
                            Mi perfil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-lg px-4 py-3 text-left transition hover:bg-white/15">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </nav>
            </aside>

            <main class="min-w-0 flex-1 p-5 sm:p-8 lg:p-10">

                <section class="relative mb-8 overflow-hidden rounded-2xl bg-[#205A3C] p-8 text-white shadow-lg sm:p-10">
                    <div class="relative z-10 max-w-2xl">
                        <span class="text-sm font-semibold uppercase tracking-[0.2em] text-green-200">
                            Jardinería Alden Paz
                        </span>

                        <h1 class="mt-4 text-3xl font-bold sm:text-4xl">
                            ¡Bienvenido, {{ auth()->user()->name }}!
                        </h1>

                        <p class="mt-4 max-w-xl text-sm leading-7 text-green-50 sm:text-base">
                            Administra tus clientes, servicios y recursos de Jardinería Alden Paz desde un solo lugar.
                        </p>

                        <span class="mt-6 inline-flex rounded-full border border-white/20 bg-white/15 px-4 py-2 text-sm font-semibold capitalize">
                            {{ $rol }}
                        </span>
                    </div>

                    <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full border-[35px] border-white/5"></div>
                    <div class="pointer-events-none absolute -bottom-32 right-32 h-64 w-64 rounded-full bg-green-400/10 blur-2xl"></div>
                </section>

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-[#205A3C]">
                        Accesos rápidos
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Selecciona el módulo que deseas administrar.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                    <a href="{{ route('clientes.index') }}"
                       class="group rounded-xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-green-100 text-2xl transition group-hover:bg-green-200">
                            👥
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Clientes</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Registrar, consultar, editar y eliminar clientes.
                        </p>
                        <span class="mt-5 inline-block text-sm font-semibold text-[#205A3C]">
                            Ir al módulo →
                        </span>
                    </a>


                    <a href="{{ route('servicios.index') }}"
                       class="group rounded-xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-green-100 text-2xl transition group-hover:bg-green-200">
                            🌱
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Servicios</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Consultar, registrar, editar y administrar servicios de jardinería.
                        </p>
                        <span class="mt-5 inline-block text-sm font-semibold text-[#205A3C]">
                            Ir al módulo →
                        </span>
                    </a>

                    <a href="{{ route('equipos.index') }}"
                       class="group rounded-xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-amber-100 text-2xl transition group-hover:bg-amber-200">
                            🛠️
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Herramientas y equipos</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Consultar, registrar y administrar herramientas y equipos.
                        </p>
                        <span class="mt-5 inline-block text-sm font-semibold text-[#205A3C]">
                        Ir al módulo →
                        </span>
                    </a>


                    @if ($esAdmin)
                        <a href="{{ route('categorias.index') }}"
                           class="group rounded-xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-blue-100 text-2xl transition group-hover:bg-blue-200">
                                🗂️
                            </div>
                            <h3 class="text-lg font-bold text-gray-800">Categorías</h3>
                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Administrar las categorías del negocio.
                            </p>
                            <span class="mt-5 inline-block text-sm font-semibold text-[#205A3C]">
                                Ir al módulo →
                            </span>
                        </a>

                        <a href="{{ route('banners.index') }}"
                           class="group rounded-xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-orange-100 text-2xl transition group-hover:bg-orange-200">
                                🖼️
                            </div>
                            <h3 class="text-lg font-bold text-gray-800">Banners</h3>
                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Administrar los banners de la página principal.
                            </p>
                            <span class="mt-5 inline-block text-sm font-semibold text-[#205A3C]">
                                Ir al módulo →
                            </span>
                        </a>

                        <a href="{{ route('usuarios.index') }}"
                           class="group rounded-xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-red-100 text-2xl transition group-hover:bg-red-200">
                                👤
                            </div>
                            <h3 class="text-lg font-bold text-gray-800">Gestión de usuarios</h3>
                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Crear, consultar, editar y eliminar cuentas del sistema.
                            </p>
                            <span class="mt-5 inline-block text-sm font-semibold text-[#205A3C]">
                                Ir al módulo →
                            </span>
                        </a>
                    @endif

                </div>

                <section class="mt-8 rounded-xl border border-green-100 bg-white p-6 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-100 text-2xl">
                            🌿
                        </div>

                        <div>
                            <h3 class="font-bold text-[#205A3C]">
                                Jardinería Alden Paz
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-gray-600">
                                Sistema de gestión administrativa para centralizar las operaciones y mantener organizado el negocio.
                            </p>
                        </div>
                    </div>
                </section>

            </main>
        </div>
    </div>
</x-app-layout>