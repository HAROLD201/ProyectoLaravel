@extends('layouts.publico')

@section('titulo', 'Inicio - Jardinería Alden Paz')

@php
    $servicios = [
        ['Diseño de Jardines', 'Proyectos a medida según el espacio y tu estilo.'],
        ['Mantenimiento', 'Poda, riego, control de maleza y limpieza periódica.'],
        ['Instalación de Césped', 'Preparación del terreno y siembra de grama natural.'],
        ['Sistemas de Riego', 'Instalación y reparación de riego eficiente.'],
        ['Poda de Arboles', 'Poda segura y retiro de residuos.'],
        ['Paisajismo', 'Plantas, Piedras y zonas de descanso.'],
    ];

    $paquetes = [
        ['Básico', 'Mantenimiento mensual de jardines pequeños.', '$50'],
        ['Premium', 'Mantenimiento, poda y riego para hogares.', '$120'],
        ['Empresarial', 'Cuidado integral para empresas e instituciones.', '$300'],
    ];
@endphp

@section('contenido')

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: var(--verde);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fs-4 fw-bold text-white" style="font-family:'Playfair Display',serif;" href="#inicio">
                <img src="{{ asset('images/logo-jardineria.png') }}" alt="Logo Jardinería Alden Paz" height="40">
                Jardinería Alden Paz
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="#servicios">Servicios</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#paquetes">Paquetes</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#galeria">Galería</a>
                    </li>

                    @guest
                        <li class="nav-item dropdown">
                            <a class="btn btn-outline-light rounded-pill fw-semibold dropdown-toggle"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-expanded="false">
                                Mi cuenta
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('login') }}">
                                        Iniciar sesión
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('register') }}">
                                        Registrarse
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endguest

                    @auth
                        <li class="nav-item dropdown">
                            <a class="btn btn-outline-light rounded-pill fw-semibold dropdown-toggle"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-expanded="false">
                                {{ Auth::user()->name }}
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">
                                @if (in_array(Auth::user()->rol, ['admin', 'empleado']))
                                    <li>
                                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                                            Panel administrativo
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <span class="dropdown-item-text text-secondary">
                                            Sesión de cliente
                                        </span>
                                    </li>
                                @endif

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            Cerrar sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth

                    <li class="nav-item">
                        <a class="btn btn-light rounded-pill fw-semibold"
                           style="color:var(--verde);"
                           href="#contacto">
                            Cotizar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @if($banners->isNotEmpty())
        <section id="inicio" class="carrusel" aria-label="Promociones y servicios">
            <div class="cinta">
                @foreach($banners as $banner)
                    <article class="slide">
                        <img class="slide-image"
                             src="{{ asset($banner->imagen) }}"
                             alt="{{ $banner->titulo }}">

                        <div class="slide-overlay"></div>

                        <div class="container slide-content">
                            <p class="fw-semibold mb-2" style="letter-spacing:.08em; color:#CFE8D4;">
                                JARDINERÍA Y PAISAJISMO
                            </p>

                            <h1>{{ $banner->titulo }}</h1>

                            @if($banner->descripcion)
                                <p class="lead">{{ $banner->descripcion }}</p>
                            @endif

                            @if($banner->enlace)
                                <a href="{{ $banner->enlace }}"
                                   class="btn btn-light btn-lg rounded-pill fw-semibold">
                                    Conocer más
                                </a>
                            @else
                                <a href="#contacto"
                                   class="btn btn-light btn-lg rounded-pill fw-semibold">
                                    Solicitar cotización
                                </a>
                            @endif

                            <a href="#paquetes"
                               class="btn btn-outline-light btn-lg rounded-pill fw-semibold ms-2">
                                Ver paquetes
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @else
        <header id="inicio" class="hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <p class="fw-semibold mb-2" style="letter-spacing:.08em; color:#CFE8D4;">
                            JARDINERÍA Y PAISAJISMO
                        </p>

                        <h1 class="display-4 fw-bold mb-3" style="font-family:'Playfair Display',serif;">
                            Diseñamos y Cuidamos el Jardín que Soñaste
                        </h1>

                        <p class="fs-5 mb-4" style="color:#E6F2E8;">
                            Servicios de jardinería y paisajismo para hogares y empresas, desde el diseño hasta el mantenimiento.
                        </p>

                        <a href="#contacto"
                           class="btn btn-light btn-lg rounded-pill fw-semibold"
                           style="color:var(--verde);">
                            Solicitar cotización
                        </a>

                        <a href="#paquetes"
                           class="btn btn-outline-light btn-lg rounded-pill fw-semibold ms-2">
                            Ver paquetes
                        </a>
                    </div>

                    <div class="col-lg-6">
                        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow">
                            <video class="w-100 h-100" autoplay loop playsinline controls>
                                <source src="{{ asset('videos/jardineria.mp4') }}" type="video/mp4">
                                Tu navegador no puede reproducir este video.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </header>
    @endif

    @if($banners->isNotEmpty())
        <section class="seccion">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <h2 class="titulo display-6 fw-bold">
                            Diseñamos y Cuidamos el Jardín que Soñaste
                        </h2>

                        <p class="fs-5">
                            Servicios de jardinería y paisajismo para hogares y empresas, desde el diseño hasta el mantenimiento.
                        </p>

                        <a href="#contacto" class="btn btn-jardin">
                            Solicitar cotización
                        </a>
                    </div>

                    <div class="col-lg-6">
                        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow">
                            <video class="w-100 h-100" autoplay loop playsinline controls>
                                <source src="{{ asset('videos/jardineria.mp4') }}" type="video/mp4">
                                Tu navegador no puede reproducir este video.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section id="servicios" class="seccion">
        <div class="container">
            <h2 class="titulo display-6 fw-bold">Nuestros Servicios</h2>

            <p class="mb-5" style="max-width:560px;">
                Todo lo que tu jardín necesita en un solo lugar.
            </p>

            <div class="row g-4">
                @foreach ($servicios as $i => $servicio)
                    <div class="col-md-6 col-lg-4">
                        <div class="tarjeta">
                            <span class="numero">
                                {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <h3 class="h5">{{ $servicio[0] }}</h3>

                            <p class="mb-0 text-secondary">
                                {{ $servicio[1] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="paquetes" class="seccion fondo-menta">
        <div class="container">
            <h2 class="titulo display-6 fw-bold">Paquetes</h2>

            <p class="mb-5">
                Elige el plan que mejor se adapte a tu espacio.
            </p>

            <div class="row g-4">
                @foreach ($paquetes as $paquete)
                    <div class="col-md-4">
                        <div class="tarjeta d-flex flex-column {{ $paquete[0] === 'Premium' ? 'border-2 border-success' : '' }}">
                            <h3 class="h5">{{ $paquete[0] }}</h3>

                            <p class="fs-3 fw-semibold" style="color:var(--verde);">
                                {{ $paquete[2] }}
                                <small class="fs-6 text-secondary">/ mes</small>
                            </p>

                            <p class="text-secondary">
                                {{ $paquete[1] }}
                            </p>

                            <a href="#contacto" class="btn btn-jardin mt-auto align-self-start">
                                Cotizar
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="galeria" class="seccion">
        <div class="container">
            <h2 class="titulo display-6 fw-bold">Galería de proyectos</h2>

            <p class="mb-5">
                Algunos de nuestros trabajos realizados.
            </p>

            <div class="row g-4">
                @for ($i = 1; $i <= 6; $i++)
                    <div class="col-md-6 col-lg-4">
                        <img src="{{ asset('images/jardin' . $i . '.jpg') }}"
                             alt="Proyecto de jardinería {{ $i }}"
                             class="w-100 rounded-4"
                             style="height:240px; object-fit:cover;">
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <section id="contacto" class="seccion fondo-menta">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2 class="titulo display-6 fw-bold">
                        Solicita tu cotización
                    </h2>

                    <p class="mb-4">
                        Cuéntanos sobre tu jardín y te respondemos pronto.
                    </p>

                    <p class="fw-semibold mb-2">
                        Teléfono: [0000-0000]
                    </p>

                    <p class="fw-semibold mb-2">
                        Correo: [usuario@dominio.com]
                    </p>

                    <p class="fw-semibold">
                        Ubicación: [Dirección completa]
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="tarjeta">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input id="nombre" type="text" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input id="telefono" type="text" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="mensaje" class="form-label">Mensaje</label>
                            <textarea id="mensaje" rows="4" class="form-control"></textarea>
                        </div>

                        <button type="button" class="btn btn-jardin">
                            Enviar solicitud
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
