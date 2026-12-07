@extends('layouts.admin')

@section('titulo', 'Detalle del cliente')

@section('contenido')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <a href="{{ route('clientes.index') }}" class="text-decoration-none text-success">← Volver a clientes</a>
        <h1 class="titulo-jardin mt-3 mb-1">Información del cliente</h1>
        <p class="text-secondary mb-0">Detalles del registro seleccionado.</p>
    </div>

    <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-jardin px-4">
        Editar cliente
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:60px;height:60px;background:#205A3C;font-size:1.5rem;">
                {{ strtoupper(substr($cliente->nombre, 0, 1)) }}
            </div>

            <div>
                <h4 class="mb-1">{{ $cliente->nombre }}</h4>
                <span class="badge {{ $cliente->estado === 'Activo' ? 'text-bg-success' : 'text-bg-secondary' }}">
                    {{ $cliente->estado }}
                </span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-md-6">
                <div class="text-secondary small">Tipo de cliente</div>
                <div class="fw-semibold">{{ $cliente->tipo_cliente }}</div>
            </div>

            <div class="col-12 col-md-6">
                <div class="text-secondary small">Nombre de empresa</div>
                <div class="fw-semibold">{{ $cliente->nombre_empresa ?: 'No registrado' }}</div>
            </div>

            <div class="col-12 col-md-6">
                <div class="text-secondary small">Identidad</div>
                <div class="fw-semibold">{{ $cliente->identidad ?: 'No registrada' }}</div>
            </div>

            <div class="col-12 col-md-6">
                <div class="text-secondary small">Correo electrónico</div>
                <div class="fw-semibold">{{ $cliente->email ?: 'No registrado' }}</div>
            </div>

            <div class="col-12 col-md-6">
                <div class="text-secondary small">Teléfono</div>
                <div class="fw-semibold">{{ $cliente->telefono ?: 'No registrado' }}</div>
            </div>

            <div class="col-12 col-md-6">
                <div class="text-secondary small">Fecha de registro</div>
                <div class="fw-semibold">{{ $cliente->created_at?->format('d/m/Y H:i') }}</div>
            </div>

            <div class="col-12">
                <div class="text-secondary small">Dirección</div>
                <div class="fw-semibold">{{ $cliente->direccion ?: 'No registrada' }}</div>
            </div>
        </div>
    </div>
</div>

@endsection
