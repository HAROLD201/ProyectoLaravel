@extends('layouts.publico')

@section('titulo', 'Solicitar cotización - Jardinería Alden Paz')

@section('contenido')

<section class="cotizacion-pagina">
    <div class="container py-5">

        <div class="text-center mb-5">
            <a href="{{ route('landing') }}" class="volver-inicio">
                ← Volver a la página principal
            </a>

            <span class="cotizacion-etiqueta">COTIZACIÓN PERSONALIZADA</span>
            <h1>Diseña el jardín de tus sueños</h1>
            <p>Selecciona los servicios y paquetes que necesitas. Nosotros nos encargamos del resto.</p>
        </div>

        @if(session('exito'))
            <div class="alert alert-success">{{ session('exito') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('cotizaciones.store') }}" id="formCotizacion">
            @csrf

            <div class="row g-4">

                <div class="col-lg-8">

                    <div class="cotizacion-panel mb-4">
                        <div class="seccion-cabecera">
                            <span>01</span>
                            <div>
                                <h2>Servicios disponibles</h2>
                                <p>Selecciona los servicios que deseas contratar.</p>
                            </div>
                        </div>

                        <div class="row g-3">
                            @forelse($servicios as $servicio)
                                <div class="col-md-6">
                                    <div class="producto-cotizacion">
                                        <div class="producto-icono">🌿</div>

                                        <h3>{{ $servicio->nombre }}</h3>
                                        <p>{{ $servicio->descripcion ?: 'Servicio profesional de jardinería.' }}</p>

                                        <div class="producto-pie">
                                            <strong>L {{ number_format($servicio->precio, 2) }}</strong>

                                            <div class="cantidad-control">
                                                <button type="button" class="cantidad-btn" data-action="restar">−</button>
                                                <input
                                                    type="number"
                                                    name="servicios[{{ $servicio->id }}]"
                                                    value="{{ old('servicios.' . $servicio->id, 0) }}"
                                                    min="0"
                                                    max="50"
                                                    data-precio="{{ $servicio->precio }}"
                                                    class="cantidad-input"
                                                    aria-label="Cantidad de {{ $servicio->nombre }}">
                                                <button type="button" class="cantidad-btn" data-action="sumar">+</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-secondary">No hay servicios disponibles actualmente.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="cotizacion-panel mb-4">
                        <div class="seccion-cabecera">
                            <span>02</span>
                            <div>
                                <h2>Paquetes especiales</h2>
                                <p>Elige una solución completa para tu jardín.</p>
                            </div>
                        </div>

                        <div class="row g-3">
                            @forelse($paquetes as $paquete)
                                <div class="col-md-6">
                                    <div class="paquete-cotizacion h-100">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h3>{{ $paquete->nombre }}</h3>
                                            <span>🌳</span>
                                        </div>

                                        <p>{{ $paquete->descripcion }}</p>

                                        <div class="paquete-incluye">
                                            <strong>Incluye:</strong>
                                            @forelse($paquete->servicios as $servicio)
                                                <small>✓ {{ $servicio->nombre }}</small>
                                            @empty
                                                <small>Servicios personalizados.</small>
                                            @endforelse
                                        </div>

                                        <div class="producto-pie mt-3">
                                            <strong>L {{ number_format($paquete->precio, 2) }}</strong>

                                            <div class="cantidad-control">
                                                <button type="button" class="cantidad-btn" data-action="restar">−</button>
                                                <input
                                                    type="number"
                                                    name="paquetes[{{ $paquete->id }}]"
                                                    value="{{ old('paquetes.' . $paquete->id, 0) }}"
                                                    min="0"
                                                    max="50"
                                                    data-precio="{{ $paquete->precio }}"
                                                    class="cantidad-input"
                                                    aria-label="Cantidad del paquete {{ $paquete->nombre }}">
                                                <button type="button" class="cantidad-btn" data-action="sumar">+</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-secondary">No hay paquetes disponibles actualmente.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="cotizacion-panel">
                        <div class="seccion-cabecera">
                            <span>03</span>
                            <div>
                                <h2>Detalles adicionales</h2>
                                <p>Cuéntanos qué necesitas para tu proyecto.</p>
                            </div>
                        </div>

                        <label for="mensaje" class="form-label fw-semibold">Mensaje (opcional)</label>
                        <textarea
                            id="mensaje"
                            name="mensaje"
                            rows="5"
                            maxlength="1000"
                            class="form-control"
                            placeholder="Describe tu jardín, ubicación, dimensiones o cualquier detalle importante...">{{ old('mensaje') }}</textarea>
                    </div>

                </div>

                <div class="col-lg-4">
                    <div class="resumen-panel">
                        <div class="resumen-icono">📋</div>
                        <h2>Tu cotización</h2>
                        <p>Resumen de los elementos seleccionados.</p>

                        <div class="resumen-contador" id="cantidadSeleccionada">
                            0 artículos seleccionados
                        </div>

                        <div id="resumenVacio" class="resumen-vacio">
                            Todavía no has seleccionado ningún servicio o paquete.
                        </div>

                        <div id="resumenSeleccion" class="d-none"></div>

                        <div class="resumen-total">
                            <span>Subtotal orientativo</span>
                            <strong id="subtotalCotizacion">L 0.00</strong>
                        </div>

                        <p class="resumen-nota">
                            El precio definitivo será confirmado por nuestro equipo después de revisar tu solicitud.
                        </p>

                        <button type="submit" class="btn-enviar-cotizacion">
                            Enviar solicitud →
                        </button>

                        <a href="{{ route('landing') }}" class="cancelar-cotizacion">
                            Seguir explorando servicios
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>
</section>

<style>
    .cotizacion-pagina {
        background: #f5f3eb;
        min-height: 80vh;
    }

    .cotizacion-pagina .volver-inicio {
        display: block;
        margin-bottom: 25px;
        color: #205A3C;
        text-decoration: none;
        font-weight: 600;
    }

    .cotizacion-etiqueta {
        display: inline-block;
        background: #e1ecdf;
        color: #205A3C;
        border-radius: 30px;
        padding: 8px 16px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .cotizacion-pagina h1 {
        color: #205A3C;
        font-weight: 800;
        margin-top: 18px;
    }

    .cotizacion-pagina .text-center > p {
        color: #737c74;
    }

    .cotizacion-panel,
    .resumen-panel {
        background: white;
        border-radius: 18px;
        padding: 25px;
        border: 1px solid #e9e9e1;
        box-shadow: 0 5px 20px rgba(0,0,0,.035);
    }

    .seccion-cabecera {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 23px;
    }

    .seccion-cabecera > span {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #e8f0e7;
        color: #205A3C;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
    }

    .seccion-cabecera h2 {
        font-size: 19px;
        font-weight: 750;
        margin: 0;
        color: #26382c;
    }

    .seccion-cabecera p {
        color: #849087;
        font-size: 13px;
        margin: 4px 0 0;
    }

    .producto-cotizacion,
    .paquete-cotizacion {
        border: 1px solid #e7e9e3;
        border-radius: 14px;
        padding: 17px;
        height: 100%;
        transition: .2s;
    }

    .producto-cotizacion:hover,
    .paquete-cotizacion:hover {
        border-color: #205A3C;
        box-shadow: 0 5px 16px rgba(32,90,60,.07);
    }

    .producto-icono {
        width: 38px;
        height: 38px;
        background: #eaf1e8;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }

    .producto-cotizacion h3,
    .paquete-cotizacion h3 {
        color: #26382c;
        font-size: 15px;
        font-weight: 750;
    }

    .producto-cotizacion p,
    .paquete-cotizacion p {
        color: #7b857d;
        font-size: 13px;
        min-height: 38px;
    }

    .producto-pie {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .producto-pie > strong {
        color: #205A3C;
        font-size: 16px;
    }

    .cantidad-control {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .cantidad-btn {
        width: 31px;
        height: 32px;
        border: 1px solid #dce4dc;
        background: #f5f7f3;
        color: #205A3C;
        border-radius: 8px;
        font-size: 18px;
        font-weight: 700;
    }

    .cantidad-btn:hover {
        background: #205A3C;
        color: white;
    }

    .cantidad-input {
        width: 40px;
        height: 32px;
        border: 1px solid #dce4dc;
        border-radius: 8px;
        text-align: center;
        font-weight: 700;
    }

    .cantidad-input::-webkit-inner-spin-button,
    .cantidad-input::-webkit-outer-spin-button {
        -webkit-appearance: none;
    }

    .cantidad-input {
        -moz-appearance: textfield;
    }

    .paquete-incluye {
        display: flex;
        flex-direction: column;
        gap: 5px;
        color: #68776b;
        font-size: 12px;
    }

    .paquete-incluye strong {
        color: #205A3C;
        margin-bottom: 3px;
    }

    .resumen-panel {
        position: sticky;
        top: 100px;
        background: #fff;
    }

    .resumen-icono {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: #eaf1e8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .resumen-panel h2 {
        color: #26382c;
        font-size: 21px;
        font-weight: 800;
    }

    .resumen-panel > p {
        font-size: 13px;
        color: #7b857d;
    }

    .resumen-contador {
        background: #eaf1e8;
        color: #205A3C;
        padding: 9px;
        text-align: center;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        margin: 20px 0;
    }

    .resumen-vacio {
        color: #89918a;
        text-align: center;
        padding: 20px 5px;
        font-size: 13px;
    }

    .resumen-linea {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 0;
        border-bottom: 1px solid #edf0eb;
        font-size: 12px;
        color: #58665b;
    }

    .resumen-linea strong {
        color: #205A3C;
        white-space: nowrap;
    }

    .resumen-total {
        border-top: 1px solid #e6eae3;
        margin-top: 20px;
        padding-top: 18px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .resumen-total span {
        color: #778078;
        font-size: 13px;
    }

    .resumen-total strong {
        font-size: 27px;
        color: #205A3C;
    }

    .resumen-nota {
        background: #f5f7f1;
        padding: 12px;
        border-radius: 9px;
        margin-top: 15px;
        font-size: 11px !important;
    }

    .btn-enviar-cotizacion {
        width: 100%;
        background: #205A3C;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 10px;
        font-weight: 750;
        margin-top: 15px;
        transition: .2s;
    }

    .btn-enviar-cotizacion:hover {
        background: #2E704B;
    }

    .cancelar-cotizacion {
        display: block;
        text-align: center;
        color: #205A3C;
        font-size: 12px;
        margin-top: 15px;
        text-decoration: none;
    }

    @media(max-width: 991px) {
        .resumen-panel {
            position: static;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formulario = document.getElementById('formCotizacion');

    if (!formulario) return;

    const entradas = formulario.querySelectorAll('.cantidad-input');
    const subtotalElemento = document.getElementById('subtotalCotizacion');
    const contadorElemento = document.getElementById('cantidadSeleccionada');
    const resumenElemento = document.getElementById('resumenSeleccion');
    const vacioElemento = document.getElementById('resumenVacio');

    const formatoMoneda = new Intl.NumberFormat('es-HN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    function actualizarResumen() {
        let subtotal = 0;
        let cantidadTotal = 0;
        let elementos = [];

        entradas.forEach(function (entrada) {
            let cantidad = Math.min(50, Math.max(0, parseInt(entrada.value) || 0));
            let precio = parseFloat(entrada.dataset.precio) || 0;

            entrada.value = cantidad;

            let contenedor = entrada.closest('.producto-cotizacion, .paquete-cotizacion');
            let nombre = contenedor.querySelector('h3').textContent.trim();

            if (cantidad > 0) {
                let total = cantidad * precio;
                subtotal += total;
                cantidadTotal += cantidad;

                elementos.push({
                    nombre: nombre,
                    cantidad: cantidad,
                    total: total
                });
            }
        });

        subtotalElemento.textContent = 'L ' + formatoMoneda.format(subtotal);
        contadorElemento.textContent = cantidadTotal + (cantidadTotal === 1 ? ' artículo seleccionado' : ' artículos seleccionados');

        resumenElemento.innerHTML = '';

        elementos.forEach(function (elemento) {
            const linea = document.createElement('div');
            linea.className = 'resumen-linea';

            const nombre = document.createElement('span');
            nombre.textContent = elemento.nombre + ' × ' + elemento.cantidad;

            const precio = document.createElement('strong');
            precio.textContent = 'L ' + formatoMoneda.format(elemento.total);

            linea.appendChild(nombre);
            linea.appendChild(precio);
            resumenElemento.appendChild(linea);
        });

        vacioElemento.classList.toggle('d-none', elementos.length > 0);
        resumenElemento.classList.toggle('d-none', elementos.length === 0);
    }

    entradas.forEach(function (entrada) {
        entrada.addEventListener('input', actualizarResumen);

        entrada.closest('.cantidad-control').querySelectorAll('.cantidad-btn').forEach(function (boton) {
            boton.addEventListener('click', function () {
                let cantidad = parseInt(entrada.value) || 0;

                if (boton.dataset.action === 'sumar' && cantidad < 50) cantidad++;
                if (boton.dataset.action === 'restar' && cantidad > 0) cantidad--;

                entrada.value = cantidad;
                actualizarResumen();
            });
        });
    });

    formulario.addEventListener('submit', function (evento) {
        const seleccionado = Array.from(entradas).some(function (entrada) {
            return (parseInt(entrada.value) || 0) > 0;
        });

        if (!seleccionado) {
            evento.preventDefault();
            alert('Selecciona al menos un servicio o paquete para enviar tu cotización.');
        }
    });

    actualizarResumen();
});
</script>

@endsection
