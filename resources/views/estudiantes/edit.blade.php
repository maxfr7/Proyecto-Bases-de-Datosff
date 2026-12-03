@extends('layouts.app')

@section('title', 'Editar estudiante')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('estudiantes.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Volver a estudiantes
        </a>

        <h3 class="fw-bold mt-3">Editar estudiante</h3>
        <p class="text-secondary">Modifica la información del estudiante.</p>
    </div>

    <div class="card shadow-sm p-4">

        <form action="{{ route('estudiantes.update', $estudiante->id_estudiante) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Primer nombre</label>
                    <input type="text" name="nombre1" class="form-control"
                           value="{{ old('nombre1', $estudiante->nombre1) }}" required>
                    @error('nombre1')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Segundo nombre</label>
                    <input type="text" name="nombre2" class="form-control"
                           value="{{ old('nombre2', $estudiante->nombre2) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Primer apellido</label>
                    <input type="text" name="apellido1" class="form-control"
                           value="{{ old('apellido1', $estudiante->apellido1) }}" required>
                    @error('apellido1')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Segundo apellido</label>
                    <input type="text" name="apellido2" class="form-control"
                           value="{{ old('apellido2', $estudiante->apellido2) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Fecha de nacimiento</label>
                    <input type="date" name="fecha_nacimiento" class="form-control"
                           value="{{ old('fecha_nacimiento', $estudiante->fecha_nacimiento) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Cliente responsable</label>
                    <select name="id_cliente" class="form-select" required>
                        <option value="">Seleccionar cliente</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id_cliente }}"
                                {{ old('id_cliente', $estudiante->id_cliente) == $cliente->id_cliente ? 'selected' : '' }}>
                                {{ $cliente->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_cliente')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Escuela</label>
                    <select name="id_escuela" class="form-select" required>
                        <option value="">Seleccionar escuela</option>
                        @foreach($escuelas as $escuela)
                            <option value="{{ $escuela->id_escuela }}"
                                {{ old('id_escuela', $estudiante->id_escuela) == $escuela->id_escuela ? 'selected' : '' }}>
                                {{ $escuela->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_escuela')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Grado escolar</label>
                    <select name="id_grado_escolar" class="form-select">
                        <option value="">Sin grado asignado</option>
                        @foreach($grados as $grado)
                            <option value="{{ $grado->id_grado_escolar }}"
                                {{ old('id_grado_escolar', $estudiante->id_grado_escolar) == $grado->id_grado_escolar ? 'selected' : '' }}>
                                {{ $grado->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('estudiantes.index') }}"
                   class="btn btn-outline-secondary">
                    Cancelar
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Guardar cambios
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
