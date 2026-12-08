
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Jardinería Alden Paz') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&family=playfair-display:500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <main class="min-h-screen grid grid-cols-1 lg:grid-cols-2 bg-[#F5F3EB]">

        <section class="relative min-h-[260px] lg:min-h-screen bg-[#205A3C] overflow-hidden">

            <div class="absolute inset-0 bg-cover bg-center"
                 style="background-image: linear-gradient(rgba(20,65,42,.48), rgba(20,65,42,.72)), url('{{ asset('images/jardin-auth.jpg') }}');">
            </div>

            <div class="relative z-10 flex flex-col justify-between h-full min-h-[260px] lg:min-h-screen p-8 sm:p-12 lg:p-16">

                <a href="{{ route('landing') }}" class="flex items-center gap-3 w-fit">
                    <img src="{{ asset('images/logo-jardineria.png') }}"
                         alt="Jardinería Alden Paz"
                         class="w-12 h-12 object-contain">

                    <span class="text-white text-xl sm:text-2xl font-semibold font-serif">
                        Jardinería Alden Paz
                    </span>
                </a>

                <div class="max-w-lg py-8">
                    <p class="text-green-100 uppercase tracking-[.25em] text-xs sm:text-sm mb-5">
                        Jardinería y paisajismo
                    </p>

                    <h1 class="text-white text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight font-serif">
                        Cultivamos espacios, creamos experiencias.
                    </h1>

                    <p class="text-green-50 mt-6 text-base sm:text-lg leading-relaxed max-w-md">
                        Cuidamos cada detalle para transformar tus espacios en lugares llenos de vida y naturaleza.
                    </p>
                </div>

                <p class="text-green-100 text-sm">
                    © {{ date('Y') }} Jardinería Alden Paz. Todos los derechos reservados.
                </p>

            </div>
        </section>

        <section class="flex items-center justify-center px-5 py-12 sm:px-10 lg:px-16">

            <div class="w-full max-w-md">

                <div class="text-center mb-8 lg:hidden">
                    <img src="{{ asset('images/logo-jardineria.png') }}"
                         alt="Logo Jardinería Alden Paz"
                         class="w-16 h-16 object-contain mx-auto">
                </div>

                {{ $slot }}

            </div>

        </section>

    </main>

</body>
</html>
