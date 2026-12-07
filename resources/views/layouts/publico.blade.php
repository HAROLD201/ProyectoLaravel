<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Jardinería Alden Paz')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --verde: #1F5C3A; --verde-oscuro: #17472D; --menta: #EDF3EA; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; color: #1A2B20; background: #F7F5EE; }
        .titulo { font-family: 'Playfair Display', serif; color: var(--verde); }
        .btn-jardin { background: var(--verde); color: #fff; border-radius: 50rem; padding: .75rem 1.75rem; font-weight: 600; border: 0; }
        .btn-jardin:hover { background: var(--verde-oscuro); color: #fff; }
        .hero { background: linear-gradient(135deg, #17472D, #2F7A4B); color: #fff; padding: 6rem 0; }
        .tarjeta { background: #fff; border: 1px solid #E2DED0; border-radius: 1rem; padding: 1.75rem; height: 100%; }
        .numero { display: inline-block; width: 44px; height: 44px; line-height: 44px; text-align: center; border-radius: 50%; background: #DCEBDD; color: var(--verde); font-weight: 600; margin-bottom: 1rem; }
        .foto { border-radius: 1rem; min-height: 200px; display: flex; align-items: flex-end; padding: 1rem; color: #fff; font-weight: 600; background: linear-gradient(160deg, #5FA073, #245F3D); }
        .seccion { padding: 5rem 0; }
        .fondo-menta { background: var(--menta); }
    </style>
</head>
<body>

    @yield('contenido')

    <footer class="text-center text-white py-4" style="background:#17261D;">
        <small>© 2026 Jardinería Alden Paz. Todos los derechos reservados.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
