<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Jardinería Alden Paz')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --verde: #1F5C3A;
            --verde-oscuro: #17472D;
            --menta: #EDF3EA;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 80px;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #1A2B20;
            background: #F7F5EE;
        }

        .titulo {
            font-family: 'Playfair Display', serif;
            color: var(--verde);
        }

        .btn-jardin {
            background: var(--verde);
            color: #fff;
            border-radius: 50rem;
            padding: .75rem 1.75rem;
            font-weight: 600;
            border: 0;
        }

        .btn-jardin:hover {
            background: var(--verde-oscuro);
            color: #fff;
        }

        .hero {
            background: linear-gradient(135deg, #17472D, #2F7A4B);
            color: #fff;
            padding: 6rem 0;
        }

        .tarjeta {
            background: #fff;
            border: 1px solid #E2DED0;
            border-radius: 1rem;
            padding: 1.75rem;
            height: 100%;
        }

        .numero {
            display: inline-block;
            width: 44px;
            height: 44px;
            line-height: 44px;
            text-align: center;
            border-radius: 50%;
            background: #DCEBDD;
            color: var(--verde);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .foto {
            border-radius: 1rem;
            min-height: 200px;
            display: flex;
            align-items: flex-end;
            padding: 1rem;
            color: #fff;
            font-weight: 600;
            background: linear-gradient(160deg, #5FA073, #245F3D);
        }

        .seccion {
            padding: 5rem 0;
        }

        .fondo-menta {
            background: var(--menta);
        }

        .navbar {
            min-height: 60px;
            z-index: 1030;
        }

        .navbar-brand {
            white-space: nowrap;
        }

        .navbar .nav-link {
            color: #fff !important;
            font-weight: 500;
            transition: opacity .2s ease;
        }

        .navbar .nav-link:hover {
            color: #DCEBDD !important;
            opacity: .85;
        }

        .navbar .dropdown-menu {
            border: 0;
            border-radius: 12px;
            padding: .5rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .15);
        }

        .navbar .dropdown-item {
            border-radius: 7px;
            padding: .6rem .9rem;
        }

        .footer-jardin {
            background: #17261D;
            color: #E6F2E8;
            padding: 40px 0 20px;
        }

        .footer-jardin h5 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .footer-jardin p {
            color: #C7D8CA;
            margin-bottom: 10px;
        }

        .footer-jardin a {
            color: #C7D8CA;
            text-decoration: none;
            transition: color .2s ease;
        }

        .footer-jardin a:hover {
            color: #fff;
        }

        .footer-redes {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .footer-redes a {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 50%;
            font-size: 18px;
        }

        .footer-redes a:hover {
            background: #2F7A4B;
            border-color: #2F7A4B;
        }

        .footer-inferior {
            border-top: 1px solid rgba(255,255,255,.15);
            margin-top: 28px;
            padding-top: 18px;
            text-align: center;
            color: #AFC3B3;
            font-size: .85rem;
        }

        .btn-redes-sociales {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 20px;
            background: #2F7A4B;
            color: #fff !important;
            border-radius: 50px;
            font-weight: 600;
        }

        .btn-redes-sociales:hover {
            background: #3B9160;
        }

        @media (min-width: 992px) {
            .navbar-expand-lg .navbar-collapse {
                display: flex !important;
                flex-basis: auto;
                visibility: visible !important;
            }

            .navbar-expand-lg .navbar-nav {
                display: flex !important;
                flex-direction: row;
                align-items: center;
            }

            .navbar-expand-lg .navbar-toggler {
                display: none !important;
            }
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                padding: 1rem 0;
            }

            .navbar-nav {
                align-items: stretch !important;
                gap: .5rem !important;
            }

            .navbar-nav .nav-item {
                width: 100%;
            }

            .navbar-nav .btn {
                display: inline-block;
                margin-top: .25rem;
            }

            .navbar-nav .dropdown-menu {
                position: static;
                margin-top: .5rem;
            }
        }
    </style>
</head>

<body>

    @yield('contenido')

<<<<<<< HEAD
    <footer class="text-center text-white py-4" style="background:#17261D;">
        <small>© 2026 Jardinería Alden Paz. Todos los derechos reservados.</small>
    </footer>
=======
    <footer class="footer-jardin">
        <div class="container">
            <div class="row g-4">

                <div class="col-md-4">
                    <h5>Jardinería Alden Paz</h5>
                    <p>
                        Creamos y cuidamos espacios verdes para brindar
                        belleza, armonía y naturaleza a tu entorno.
                    </p>
                </div>

                <div class="col-md-4">
                    <h5>Contáctanos</h5>

                    <p>
                        <i class="fa-solid fa-phone me-2"></i>
                        <a href="tel:+50400000000">+504 8780-5837</a>
                    </p>

                    <p>
                        <i class="fa-solid fa-envelope me-2"></i>
                        <a href="mailto:correo@ejemplo.com">aldenpaz0102@gmail.com</a>
                    </p>

                    <p>
                        <i class="fa-solid fa-location-dot me-2"></i>
                        Honduras
                    </p>
                </div>

                <div class="col-md-4">
                    <h5>Síguenos</h5>

                    <p>
                        Encuéntranos en nuestras redes sociales y conoce
                        nuestros proyectos de jardinería.
                    </p>

                    <a href="{{ route('redes-sociales') }}" class="btn-redes-sociales">
                        Ver nuestros perfiles
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
        </footer>
>>>>>>> origin/Harold

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
