
@extends('layouts.app')

@section('title', 'Registrar estudiante')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Registrar estudiante</h3>
            <p class="text-secondary">Ingresa los datos del estudiante.</p>
        </div>

        <a href="{{ route('estudiantes.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Regresar
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los siguientes errores:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('estudiantes.store') }}" method="POST">
                @csrf

                <h5 class="fw-bold mb-3">Información personal</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Primer nombre *</label>
                        <input type="text" name="nombre1"
                               class="form-control"
                               value="{{ old('nombre1') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Segundo nombre</label>
                        <input type="text" name="nombre2"
                               class="form-control"
                               value="{{ old('nombre2') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Primer apellido *</label>
                        <input type="text" name="apellido1"
                               class="form-control"
                               value="{{ old('apellido1') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Segundo apellido</label>
                        <input type="text" name="apellido2"
                               class="form-control"
                               value="{{ old('apellido2') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de nacimiento</label>
                        <input type="date" name="fecha_nacimiento"
                               class="form-control"
                               value="{{ old('fecha_nacimiento') }}">
                    </div>

                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Información académica y familiar</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cliente / Responsable *</label>

                        <select name="id_cliente" class="form-select" required>
                            <option value="">Seleccionar cliente</option>

                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id_cliente }}"
                                    {{ old('id_cliente') == $cliente->id_cliente ? 'selected' : '' }}>
                                    {{ $cliente->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Escuela *</label>

                        <select name="id_escuela" class="form-select" required>
                            <option value="">Seleccionar escuela</option>

                            @foreach ($escuelas as $escuela)
                                <option value="{{ $escuela->id_escuela }}"
                                    {{ old('id_escuela') == $escuela->id_escuela ? 'selected' : '' }}>
                                    {{ $escuela->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Grado escolar</label>

                        <select name="id_grado_escolar" class="form-select">
                            <option value="">Seleccionar grado</option>

                            @foreach ($grados as $grado)
                                <option value="{{ $grado->id_grado_escolar }}"
                                    {{ old('id_grado_escolar') == $grado->id_grado_escolar ? 'selected' : '' }}>
                                    {{ $grado->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save"></i> Guardar estudiante
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
