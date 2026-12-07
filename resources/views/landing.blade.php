@extends('layouts.publico')

@section('titulo', 'Inicio - Jardinería Don Juan')

@section('contenido')
    @if($banners->isNotEmpty())
        <section id="inicio" class="carrusel" aria-label="Promociones y servicios">
            <div class="cinta">
                @foreach($banners as $banner)
                    <article class="slide">
                        <img class="slide-image" src="{{ asset($banner->imagen) }}" alt="">
                        <div class="slide-overlay"></div>
                        <div class="container slide-content">
                            <h1>{{ $banner->titulo }}</h1>
                            @if($banner->descripcion)
                                <p class="lead">{{ $banner->descripcion }}</p>
                            @endif
                            @if($banner->enlace)
                                <a href="{{ $banner->enlace }}" class="btn btn-success btn-lg">Conocer más</a>
                            @else
                                <a href="#contacto" class="btn btn-success btn-lg">Solicitar cotización</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @else
        <header id="inicio" class="py-5 text-center bg-light">
            <div class="container">
                <h1>Diseñamos y cuidamos tu jardín</h1>
                <p class="lead">Servicios de jardinería y paisajismo para hogares y empresas.</p>
                <a href="#contacto" class="btn btn-success btn-lg">Solicitar cotización</a>
            </div>
        </header>
    @endif

    <section id="servicios" class="py-5"><div class="container"><h2>Servicios</h2></div></section>
    <section id="paquetes" class="py-5 bg-light"><div class="container"><h2>Paquetes</h2></div></section>
    <section id="galeria" class="py-5"><div class="container"><h2>Galería</h2></div></section>
    <section id="contacto" class="py-5 bg-light"><div class="container"><h2>Contacto</h2></div></section>
@endsection