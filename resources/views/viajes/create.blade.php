@extends('layouts.app')

@section('title', 'Crear viaje')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Crear viaje</h3>
        <p class="text-secondary mb-0">Registrar un nuevo viaje programado</p>
    </div>

    <a href="{{ route('rutas.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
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

<div class="card stat-card p-4">
    <form action="{{ route('viajes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Horario</label>

            <select name="id_horario" class="form-select" required>
                <option value="">Seleccione un horario</option>

                @foreach($horarios as $horario)
                    <option value="{{ $horario->id_horario }}"
                        {{ old('id_horario') == $horario->id_horario ? 'selected' : '' }}>

                        {{ $horario->ruta }} |
                        {{ ucfirst($horario->dia) }} |
                        {{ $horario->hora_salida }} - {{ $horario->hora_llegada }} |
                        Bus: {{ $horario->placa }}

                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Fecha del viaje</label>

            <input
                type="date"
                name="fecha"
                class="form-control"
                value="{{ old('fecha') }}"
                required
            >
            <small class="text-secondary">
                La fecha debe coincidir con el día configurado en el horario.
            </small>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('rutas.index') }}" class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar viaje
            </button>
        </div>
    </form>
</div>

@endsection
