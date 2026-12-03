
@extends('layouts.app')

@section('title', 'Editar niñera')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Editar niñera</h3>
    <p class="text-secondary">Modificá la información del trabajador.</p>
</div>

<div class="card stat-card p-4">

    <form action="{{ route('tripulantes.update', $tripulante->id_tripulante) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Primer nombre *</label>
                <input type="text" name="nombre1" class="form-control"
                       value="{{ old('nombre1', $tripulante->nombre1) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Segundo nombre</label>
                <input type="text" name="nombre2" class="form-control"
                       value="{{ old('nombre2', $tripulante->nombre2) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Primer apellido *</label>
                <input type="text" name="apellido1" class="form-control"
                       value="{{ old('apellido1', $tripulante->apellido1) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Segundo apellido</label>
                <input type="text" name="apellido2" class="form-control"
                       value="{{ old('apellido2', $tripulante->apellido2) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control"
                       value="{{ old('telefono', $tripulante->telefono) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Fecha de nacimiento *</label>
                <input type="date" name="fecha_nacimiento" class="form-control"
                       value="{{ old('fecha_nacimiento', $tripulante->fecha_nacimiento) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nivel académico</label>
                <select name="id_nivel_academico" class="form-select">
                    <option value="">Seleccionar nivel</option>

                    @foreach($niveles as $nivel)
                        <option value="{{ $nivel->id_nivel_academico }}"
                            {{ old('id_nivel_academico', $tripulante->id_nivel_academico) == $nivel->id_nivel_academico ? 'selected' : '' }}>
                            {{ $nivel->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Actualizar
            </button>

            <a href="{{ route('trabajadores.index') }}"
               class="btn btn-outline-secondary">
                Cancelar
            </a>
        </div>

    </form>

</div>

@endsection
