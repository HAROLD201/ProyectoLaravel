@extends('layouts.publico')

@section('titulo', 'Inicio - Jardinería Don Juan')

@section('contenido')
    <header id="inicio" class="py-5 text-center bg-light">
        <div class="container">
            <h1>Diseñamos y Cuidamos tu Jardín</h1>
            <p class="lead">Servicios de jardinería y paisajismo para hogares y empresas.</p>
            <a href="#contacto" class="btn btn-success btn-lg">Solicitar cotización</a>
        </div>
    </header>

    <section id="Servicios" class="py-5"><div class="container"><h2>Servicios</h2></div></section>
    <section id="Paquetes" class="py-5 bg-light"><div class="container"><h2>Paquetes</h2></div></section>
    <section id="Galería" class="py-5"><div class="container"><h2>Galería</h2></div></section>
    <section id="Contacto" class="py-5 bg-light"><div class="container"><h2>Contacto</h2></div></section>
@endsection