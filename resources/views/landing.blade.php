@extends('layouts.publico')

@section('titulo', 'Inicio - Jardinería Alden Paz')

@section('contenido')

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: var(--verde);">
        <div class="container">

            <a class="navbar-brand fw-bold text-white"
               href="#inicio"
               style="font-family:'Playfair Display',serif;">
                Jardinería Alden Paz
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menu"
                    aria-controls="menu"
                    aria-expanded="false"
                    aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                    <li class="nav-item">
                        <a class="nav-link text-white" href="#servicios">Servicios</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="#paquetes">Paquetes</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="#galeria">Galería</a>
                    </li>

                    @guest
                        <li class="nav-item dropdown">
                            <button class="btn btn-outline-light rounded-pill fw-semibold dropdown-toggle"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                Mi cuenta
                            </button>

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
                            <button class="btn btn-outline-light rounded-pill fw-semibold dropdown-toggle"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                {{ Auth::user()->name }}
                            </button>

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

    <section id="servicios" class="seccion">
        <div class="container">

            <h2 class="titulo display-6 fw-bold">Nuestros Servicios</h2>

                         <p class="mb-5" style="max-width:560px;">
                            Todo lo que tu jardín necesita en un solo lugar.
                        </p>               

            
            <div class="row g-4">
                @forelse ($servicios as $i => $servicio)
                    <div class="col-md-6 col-lg-4">
                        <div class="tarjeta">

                        <span class="numero">
                            {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                    <h3 class="h5">{{ $servicio->nombre }}</h3>

                        <p class="mb-0 text-secondary">
                            {{ $servicio->descripcion ?: 'Consulta con nosotros para conocer más sobre este servicio.' }}
                        </p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <p class="text-secondary mb-0">
                            Próximamente encontrarás nuestros servicios de jardinería.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    
<section id="paquetes" class="seccion fondo-menta">
    <div class="container">

        <h2 class="titulo display-6 fw-bold">Nuestros Paquetes</h2>

        <p class="mb-5">
            Elige el paquete que mejor se adapte a tu espacio.
        </p>

        <div class="row g-4">

            @forelse ($paquetes as $paquete)

                <div class="col-md-6 col-lg-4">
                    <div class="tarjeta d-flex flex-column h-100">

                        @if($paquete->imagen)
                            <img src="{{ asset('storage/'.$paquete->imagen) }}"
                                 alt="{{ $paquete->nombre }}"
                                 class="w-100 rounded-3 mb-3"
                                 style="height:200px; object-fit:cover;">
                        @endif

                        <h3 class="h5">{{ $paquete->nombre }}</h3>

                        <p class="fs-3 fw-semibold" style="color:var(--verde);">
                            L {{ number_format($paquete->precio, 2) }}
                        </p>

                        <p class="text-secondary">
                            {{ $paquete->descripcion }}
                        </p>

                        <h4 class="fw-semibold fs-6 mt-2">Incluye:</h4>

                        <ul class="text-secondary mb-4">
                            @forelse($paquete->servicios as $servicio)
                                <li>{{ $servicio->nombre }}</li>
                            @empty
                                <li>Servicios por confirmar.</li>
                            @endforelse
                        </ul>

                        <a href="#contacto"
                           class="btn btn-jardin mt-auto align-self-start">
                            Cotizar
                        </a>

                    </div>
                </div>

            @empty

                <div class="col-12 text-center py-4">
                    <p class="text-secondary mb-0">
                        Próximamente encontrarás nuestros paquetes de jardinería.
                    </p>
                </div>

            @endforelse

            </div>

        </div>
    </section>


    <section id="galeria" class="seccion">
        <div class="container">

            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
                <div>
                    <h2 class="titulo display-6 fw-bold">Galería de proyectos</h2>
                    <p class="mb-0 text-secondary">
                        Conoce algunos de nuestros trabajos de jardinería y paisajismo.
                    </p>
                </div>
            </div>

            @if($banners->isNotEmpty())

                <div class="galeria-contenedor">

                    <button type="button"
                            class="galeria-flecha galeria-anterior"
                            aria-label="Fotografías anteriores"
                            hidden>
                        &#10094;
                    </button>

                    <div class="galeria-viewport" id="galeriaViewport">
                        <div class="galeria-track" id="galeriaTrack">

                            @foreach($banners as $banner)
                                <article class="galeria-item">

                                    <div class="galeria-imagen">
                                        <img src="{{ asset('storage/' . $banner->imagen) }}"
                                             alt="{{ $banner->titulo }}"
                                             loading="lazy">
                                    </div>

                                    <div class="galeria-info">
                                        <h3>{{ $banner->titulo }}</h3>

                                        @if($banner->descripcion)
                                            <p>{{ $banner->descripcion }}</p>
                                        @endif
                                    </div>

                                </article>
                            @endforeach

                        </div>
                    </div>

                    <button type="button"
                            class="galeria-flecha galeria-siguiente"
                            aria-label="Fotografías siguientes"
                            hidden>
                        &#10095;
                    </button>

                </div>

                <div class="galeria-indicadores" id="galeriaIndicadores"></div>

            @else

                <div class="text-center py-5">
                    <p class="text-secondary mb-0">
                        Próximamente encontrarás aquí nuestros proyectos de jardinería.
                    </p>
                </div>

            @endif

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
                        @auth
                            @if (session('exito'))
                                <div class="alert alert-success">{{ session('exito') }}</div>
                            @endif
                        

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('cotizaciones.store') }}">
                            @csrf

                            <h3 class="h6 fw-bold">Servicios</h3>
                            @foreach ($servicios as $servicio)
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label for="servicio-{{ $servicio->id }}">
                                        {{ $servicio->nombre }}
                                        <small class="text-secondary">L {{ number_format($servicio->precio, 2) }}</small>
                                    </label>
                                    <input id="servicio-{{ $servicio->id }}" type="number" min="0" max="50"
                                            name="servicios[{{ $servicio->id }}]"
                                            value="{{ old('servicios.' . $servicio->id, 0) }}"
                                            class="form-control" style="width:80px;">
                                </div>
                            @endforeach

                            <h3 class="h6 fw-bold mt-4">Paquetes</h3>
                            @foreach ($paquetes as $paquete)
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label for="paquete-{{ $paquete->id }}">
                                        {{ $paquete->nombre }}
                                        <small class="text-secondary">L {{ number_format($paquete->precio, 2) }}</small>
                                    </label>
                                    <input id="paquete-{{ $paquete->id }}" type="number" min="0" max="50"
                                            name="paquetes[{{ $paquete->id }}]"
                                            value="{{ old('paquetes.' . $paquete->id, 0) }}"
                                            class="form-control" style="width:80px;">
                                </div>
                            @endforeach

                            <div class="mb-3 mt-4">
                                <label for="mensaje" class="form-label">Mensaje (opcional)</label>
                                <textarea id="mensaje" name="mensaje" rows="3" class="form-control">{{ old('mensaje') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-jardin">Enviar solicitud</button>
                        </form>
                    @else
                        <div class="text-center py-4 px-2">
                            <h3 class="h4 titulo mb-2">Inicia sesión para cotizar</h3>
                            <p class="text-secondary mb-4">
                                Así puedes elegir varios servicios y paquetes y enviarnos tu solicitud en un solo paso.
                            </p>
                            <a href="{{ route('login') }}" class="btn btn-jardin btn-lg">Iniciar sesión para cotizar</a>
                            <p class="small text-secondary mt-3 mb-0">
                                ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a>
                            </p>
                        </div>
                    @endif
                </div>
                

            </div>
        </div>
    </section>

    <style>
        .galeria-contenedor {
            position: relative;
            padding: 0 48px;
        }

        .galeria-viewport {
            width: 100%;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            scrollbar-width: none;
        }

        .galeria-viewport::-webkit-scrollbar {
            display: none;
        }

        .galeria-track {
            display: flex;
            gap: 20px;
        }

        .galeria-item {
            flex: 0 0 calc((100% - 40px) / 3);
            min-width: 0;
            scroll-snap-align: start;
            background: #fff;
            border: 1px solid #E2DED0;
            border-radius: 16px;
            overflow: hidden;
        }

        .galeria-imagen {
            width: 100%;
            height: 220px;
            overflow: hidden;
            background: #E8EDE6;
        }

        .galeria-imagen img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .galeria-item:hover .galeria-imagen img {
            transform: scale(1.06);
        }

        .galeria-info {
            padding: 16px;
        }

        .galeria-info h3 {
            font-family: 'Playfair Display', serif;
            color: var(--verde);
            font-size: 1.15rem;
            margin-bottom: 6px;
        }

        .galeria-info p {
            color: #68736B;
            font-size: .9rem;
            margin: 0;
        }

        .galeria-flecha {
            position: absolute;
            top: 110px;
            z-index: 2;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 50%;
            background: var(--verde);
            color: white;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 3px 12px rgba(0,0,0,.15);
            transition: background .2s ease;
        }

        .galeria-flecha:hover {
            background: var(--verde-oscuro);
        }

        .galeria-flecha[hidden] {
            display: none !important;
        }

        .galeria-anterior {
            left: 0;
        }

        .galeria-siguiente {
            right: 0;
        }

        .galeria-indicadores {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 24px;
        }

        .galeria-indicador {
            width: 9px;
            height: 9px;
            border: 0;
            border-radius: 50%;
            background: #C6D3C8;
            padding: 0;
            cursor: pointer;
        }

        .galeria-indicador.activo {
            background: var(--verde);
            transform: scale(1.2);
        }

        @media (max-width: 767.98px) {
            .galeria-contenedor {
                padding: 0 38px;
            }

            .galeria-item {
                flex: 0 0 100%;
            }

            .galeria-imagen {
                height: 230px;
            }

            .galeria-flecha {
                top: 115px;
                width: 32px;
                height: 32px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .galeria-viewport {
                scroll-behavior: auto;
            }

            .galeria-imagen img {
                transition: none;
            }
        }
    </style>

    @if($banners->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const viewport = document.getElementById('galeriaViewport');
                const track = document.getElementById('galeriaTrack');
                const indicadores = document.getElementById('galeriaIndicadores');
                const anterior = document.querySelector('.galeria-anterior');
                const siguiente = document.querySelector('.galeria-siguiente');

                if (!viewport || !track || !indicadores || !anterior || !siguiente) {
                    return;
                }

                const tarjetas = Array.from(track.children);
                let posicion = 0;
                let intervalo = null;
                let maximo = 0;
                let temporizadorResize = null;

                function tarjetasVisibles() {
                    if (window.innerWidth < 768) {
                        return 1;
                    }

                    return 3;
                }

                function distanciaTarjeta() {
                    if (!tarjetas.length) {
                        return 0;
                    }

                    const estilo = window.getComputedStyle(track);
                    const espacio = parseFloat(estilo.gap) || 0;

                    return tarjetas[0].getBoundingClientRect().width + espacio;
                }

                function calcularMaximo() {
                    return Math.max(0, tarjetas.length - tarjetasVisibles());
                }

                function crearIndicadores() {
                    indicadores.innerHTML = '';

                    if (maximo === 0) {
                        return;
                    }

                    for (let i = 0; i <= maximo; i++) {
                        const boton = document.createElement('button');
                        boton.type = 'button';
                        boton.className = 'galeria-indicador';
                        boton.setAttribute('aria-label', 'Ir a la posición ' + (i + 1));

                        boton.addEventListener('click', function () {
                            posicion = i;
                            actualizar();
                            reiniciarIntervalo();
                        });

                        indicadores.appendChild(boton);
                    }
                }

                function actualizar() {
                    posicion = Math.max(0, Math.min(posicion, maximo));

                    viewport.scrollTo({
                        left: posicion * distanciaTarjeta(),
                        behavior: 'smooth'
                    });

                    anterior.hidden = maximo === 0 || posicion === 0;
                    siguiente.hidden = maximo === 0 || posicion === maximo;

                    Array.from(indicadores.children).forEach(function (boton, i) {
                        boton.classList.toggle('activo', i === posicion);
                    });
                }

                function detenerIntervalo() {
                    if (intervalo !== null) {
                        clearInterval(intervalo);
                        intervalo = null;
                    }
                }

                function avanzar() {
                    if (maximo === 0) {
                        detenerIntervalo();
                        return;
                    }

                    if (posicion < maximo) {
                        posicion++;
                    } else {
                        posicion = 0;
                    }

                    actualizar();
                }

                function retroceder() {
                    if (posicion > 0) {
                        posicion--;
                    }

                    actualizar();
                }

                function reiniciarIntervalo() {
                    detenerIntervalo();

                    if (maximo > 0) {
                        intervalo = setInterval(avanzar, 5000);
                    }
                }

                function configurarCarrusel() {
                    maximo = calcularMaximo();
                    posicion = Math.min(posicion, maximo);

                    crearIndicadores();
                    actualizar();
                    reiniciarIntervalo();
                }

                siguiente.addEventListener('click', function () {
                    if (posicion < maximo) {
                        posicion++;
                        actualizar();
                        reiniciarIntervalo();
                    }
                });

                anterior.addEventListener('click', function () {
                    if (posicion > 0) {
                        retroceder();
                        reiniciarIntervalo();
                    }
                });

                viewport.addEventListener('mouseenter', detenerIntervalo);
                viewport.addEventListener('mouseleave', reiniciarIntervalo);

                window.addEventListener('resize', function () {
                    clearTimeout(temporizadorResize);
                    temporizadorResize = setTimeout(configurarCarrusel, 120);
                });

                configurarCarrusel();
            });
        </script>
    @endif

@endsection
