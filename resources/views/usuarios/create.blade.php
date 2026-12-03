
@extends('layouts.app')

@section('title', 'Crear cuenta de usuario')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Crear cuenta de usuario</h3>
        <p class="text-secondary mb-0">
            Registra las credenciales de acceso de un cliente o conductor.
        </p>
    </div>

    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

{{-- Mensajes de error --}}
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Revisa los siguientes errores:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card stat-card p-4">

    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf

        <div class="row g-3">

            {{-- Tipo de cuenta --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Tipo de cuenta
                </label>

                <select name="rol" id="rol" class="form-select" required>
                    <option value="">Seleccione un rol</option>
                    <option value="cliente" {{ old('rol') == 'cliente' ? 'selected' : '' }}>
                        Cliente
                    </option>
                    <option value="conductor" {{ old('rol') == 'conductor' ? 'selected' : '' }}>
                        Conductor
                    </option>
                </select>
            </div>

            {{-- Seleccionar cliente --}}
            <div class="col-md-6" id="campoCliente" style="display:none;">
                <label class="form-label fw-semibold">
                    Seleccionar cliente
                </label>

                <select name="id_persona" id="cliente" class="form-select">
                    <option value="">Seleccione un cliente</option>

                    @foreach($clientes as $cliente)
                        <option
                            value="{{ $cliente->id_cliente }}"
                            {{ old('id_persona') == $cliente->id_cliente && old('rol') == 'cliente' ? 'selected' : '' }}
                        >
                            {{ $cliente->nombre }}
                        </option>
                    @endforeach
                </select>

                @if(count($clientes) == 0)
                    <small class="text-danger">
                        No hay clientes disponibles para asignar.
                    </small>
                @endif
            </div>

            {{-- Seleccionar conductor --}}
            <div class="col-md-6" id="campoConductor" style="display:none;">
                <label class="form-label fw-semibold">
                    Seleccionar conductor
                </label>

                <select name="id_persona" id="conductor" class="form-select">
                    <option value="">Seleccione un conductor</option>

                    @foreach($conductores as $conductor)
                        <option
                            value="{{ $conductor->id_conductor }}"
                            {{ old('id_persona') == $conductor->id_conductor && old('rol') == 'conductor' ? 'selected' : '' }}
                        >
                            {{ $conductor->nombre }}
                        </option>
                    @endforeach
                </select>

                @if(count($conductores) == 0)
                    <small class="text-danger">
                        No hay conductores disponibles para asignar.
                    </small>
                @endif
            </div>

            {{-- Nombre de usuario --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Nombre de usuario
                </label>

                <input
                    type="text"
                    name="nombre_usuario"
                    class="form-control"
                    maxlength="50"
                    value="{{ old('nombre_usuario') }}"
                    placeholder="Ejemplo: juan123"
                    required
                >
            </div>

            {{-- Contraseña --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Contraseña
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Mínimo 8 caracteres"
                    required
                >
            </div>

            {{-- Confirmar contraseña --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Confirmar contraseña
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Repita la contraseña"
                    required
                >
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-person-check"></i> Crear cuenta
            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const rol = document.getElementById('rol');

        const campoCliente = document.getElementById('campoCliente');
        const campoConductor = document.getElementById('campoConductor');

        const cliente = document.getElementById('cliente');
        const conductor = document.getElementById('conductor');

        function actualizarCampos() {

            const esCliente = rol.value === 'cliente';
            const esConductor = rol.value === 'conductor';

            campoCliente.style.display = esCliente ? 'block' : 'none';
            campoConductor.style.display = esConductor ? 'block' : 'none';

            cliente.disabled = !esCliente;
            conductor.disabled = !esConductor;

            cliente.required = esCliente;
            conductor.required = esConductor;
        }

        rol.addEventListener('change', actualizarCampos);

        actualizarCampos();
    });
</script>
@endpush
