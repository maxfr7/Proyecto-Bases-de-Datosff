@extends('layouts.app')

@section('title', 'Editar viaje')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Editar viaje</h3>
        <p class="text-secondary mb-0">
            Modificar información del viaje #{{ $viaje->id_viaje }}
        </p>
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
    <form action="{{ route('viajes.update', $viaje->id_viaje) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Horario</label>

            <select name="id_horario" class="form-select" required>
                @foreach($horarios as $horario)
                    <option value="{{ $horario->id_horario }}"
                        {{ old('id_horario', $viaje->id_horario) == $horario->id_horario ? 'selected' : '' }}>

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
                value="{{ old('fecha', $viaje->fecha) }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Estado del viaje</label>

            <select name="id_estado_viaje" class="form-select" required>
                @foreach($estados as $estado)
                    <option value="{{ $estado->id_estado_viaje }}"
                        {{ old('id_estado_viaje', $viaje->id_estado_viaje) == $estado->id_estado_viaje ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $estado->nombre)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Inicio real</label>

                <input
                    type="datetime-local"
                    name="inicio_real"
                    class="form-control"
                    value="{{ old('inicio_real', $viaje->inicio_real ? date('Y-m-d\TH:i', strtotime($viaje->inicio_real)) : '') }}"
                >
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Finalización real</label>

                <input
                    type="datetime-local"
                    name="fin_real"
                    class="form-control"
                    value="{{ old('fin_real', $viaje->fin_real ? date('Y-m-d\TH:i', strtotime($viaje->fin_real)) : '') }}"
                >
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('rutas.index') }}" class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Actualizar viaje
            </button>
        </div>
    </form>
</div>

@endsection
