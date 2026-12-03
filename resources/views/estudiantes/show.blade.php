
@extends('layouts.app')

@section('title', 'Ficha del estudiante')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Ficha del estudiante</h3>
        <p class="text-secondary mb-0">
            Información y tarjeta RFID asignada
        </p>
    </div>

    <a href="{{ route('estudiantes.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
        Volver
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

{{-- INFORMACIÓN DEL ESTUDIANTE --}}
<div class="card stat-card p-4 mb-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-person"></i>
        Información del estudiante
    </h5>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="text-secondary">Nombre</label>
            <div class="fw-semibold">
                {{ $estudiante->nombre_estudiante }}
            </div>
        </div>

        <div class="col-md-6">
            <label class="text-secondary">Cliente responsable</label>
            <div class="fw-semibold">
                {{ $estudiante->cliente_nombre }}
                {{ $estudiante->cliente_apellido }}
            </div>
        </div>

        <div class="col-md-6">
            <label class="text-secondary">Escuela</label>
            <div class="fw-semibold">
                {{ $estudiante->nombre_escuela }}
            </div>
        </div>

        <div class="col-md-6">
            <label class="text-secondary">Grado</label>
            <div class="fw-semibold">
                {{ $estudiante->nombre_grado ?? 'Sin asignar' }}
            </div>
        </div>

        <div class="col-md-6">
            <label class="text-secondary">Fecha de nacimiento</label>
            <div class="fw-semibold">
                {{ $estudiante->fecha_nacimiento ?? 'No registrada' }}
            </div>
        </div>

        <div class="col-md-6">
            <label class="text-secondary">Estado</label>
            <div>
                @if($estudiante->activo)
                    <span class="badge bg-success">Activo</span>
                @else
                    <span class="badge bg-danger">Inactivo</span>
                @endif
            </div>
        </div>

    </div>

</div>

{{-- TARJETA RFID --}}
<div class="card stat-card p-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-credit-card"></i>
        Tarjeta RFID
    </h5>

    @if($tarjeta)

        <div class="alert alert-success mb-0">
            <div class="fw-bold mb-1">
                <i class="bi bi-check-circle"></i>
                Tarjeta asignada
            </div>

            <div>
                UID:
                <strong>{{ $tarjeta->codigo_uid }}</strong>
            </div>

            <div class="small mt-1">
                Fecha de emisión: {{ $tarjeta->emitida_en }}
            </div>
        </div>

    @else

        <p class="text-secondary">
            Este estudiante todavía no tiene una tarjeta RFID activa.
        </p>

        <form action="{{ route('estudiantes.tarjeta.asignar', $estudiante->id_estudiante) }}"
              method="POST">

            @csrf

            <div class="row g-3 align-items-end">

                <div class="col-md-8">
                    <label class="form-label">
                        Código UID de la tarjeta
                    </label>

                    <input
                        type="text"
                        name="codigo_uid"
                        class="form-control"
                        placeholder="Ejemplo: A1B2C3D4"
                        value="{{ old('codigo_uid') }}"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-credit-card"></i>
                        Asignar tarjeta
                    </button>
                </div>

            </div>

        </form>

    @endif

</div>

@endsection
