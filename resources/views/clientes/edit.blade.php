@extends('layouts.admin')

@section('titulo', 'Editar cliente')

@section('contenido')

<div class="mb-4">
    <a href="{{ route('clientes.index') }}" class="text-decoration-none text-success">← Volver a clientes</a>
    <h1 class="titulo-jardin mt-3 mb-1">Editar cliente</h1>
    <p class="text-secondary">Actualiza la información de {{ $cliente->nombre }}.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Revisa los siguientes errores:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('clientes.update', $cliente) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Nombre completo *</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $cliente->nombre) }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Tipo de cliente *</label>
                    <select name="tipo_cliente" id="tipo_cliente" class="form-select" required>
                        <option value="Persona" @selected(old('tipo_cliente', $cliente->tipo_cliente) === 'Persona')>Persona</option>
                        <option value="Empresa" @selected(old('tipo_cliente', $cliente->tipo_cliente) === 'Empresa')>Empresa</option>
                    </select>
                </div>

                <div class="col-12" id="campo_empresa">
                    <label class="form-label fw-semibold">Nombre de la empresa</label>
                    <input type="text" name="nombre_empresa" class="form-control" value="{{ old('nombre_empresa', $cliente->nombre_empresa) }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Identidad</label>
                    <input type="text" name="identidad" class="form-control" value="{{ old('identidad', $cliente->identidad) }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Correo electrónico</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $cliente->email) }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $cliente->telefono) }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Estado *</label>
                    <select name="estado" class="form-select" required>
                        <option value="Activo" @selected(old('estado', $cliente->estado) === 'Activo')>Activo</option>
                        <option value="Inactivo" @selected(old('estado', $cliente->estado) === 'Inactivo')>Inactivo</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Dirección</label>
                    <textarea name="direccion" class="form-control" rows="3">{{ old('direccion', $cliente->direccion) }}</textarea>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4">
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary px-4">Cancelar</a>
                <button type="submit" class="btn btn-jardin px-4">Actualizar cliente</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const tipoCliente = document.getElementById('tipo_cliente');
    const campoEmpresa = document.getElementById('campo_empresa');
    const nombreEmpresa = campoEmpresa.querySelector('input');

    function actualizarCampoEmpresa() {
        const esEmpresa = tipoCliente.value === 'Empresa';
        campoEmpresa.style.display = esEmpresa ? 'block' : 'none';
        nombreEmpresa.required = esEmpresa;

        if (!esEmpresa) {
            nombreEmpresa.value = '';
        }
    }

    tipoCliente.addEventListener('change', actualizarCampoEmpresa);
    actualizarCampoEmpresa();
</script>
@endpush
