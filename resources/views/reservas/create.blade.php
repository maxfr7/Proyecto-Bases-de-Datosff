
@extends('layouts.app')

@section('title', 'Nueva reserva')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Nueva reserva</h3>
    <p class="text-secondary mb-0">
        Asigna un horario y un asiento a un estudiante.
    </p>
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

    <form action="{{ route('reservas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Estudiante y contrato *
            </label>

            <select name="id_detalle" class="form-select" required>
                <option value="">Seleccionar estudiante</option>

                @foreach($detalles as $detalle)
                    <option value="{{ $detalle->id_detalle }}"
                        {{ old('id_detalle') == $detalle->id_detalle ? 'selected' : '' }}>
                        {{ $detalle->descripcion }}
                        ({{ $detalle->fecha_inicio }} - {{ $detalle->fecha_fin }})
                    </option>
                @endforeach
            </select>

            @error('id_detalle')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Horario *
            </label>

            <select name="id_horario" class="form-select" required>
                <option value="">Seleccionar horario</option>


            @foreach ($horarios as $horario)
                <option value="{{ $horario->id_horario }}"
                    {{ old('id_horario') == $horario->id_horario ? 'selected' : '' }}>

                    {{ $horario->nombre_ruta }}
                    | Día: {{ $horario->dia }}
                    | Bus: {{ $horario->placa }}
                    | Salida: {{ $horario->hora_salida }}
                    | Llegada: {{ $horario->hora_llegada }}
                    | {{ $horario->numero_asientos }} asientos

                </option>
            @endforeach

            </select>

            @error('id_horario')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="row">

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">
                    Número de asiento *
                </label>

                <input type="number"
                       name="numero_asiento"
                       class="form-control"
                       min="1"
                       max="255"
                       value="{{ old('numero_asiento') }}"
                       required>

                @error('numero_asiento')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">
                    Fecha de inicio *
                </label>

                <input type="date"
                       name="fecha_inicio"
                       class="form-control"
                       value="{{ old('fecha_inicio') }}"
                       required>

                @error('fecha_inicio')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">
                    Fecha de finalización *
                </label>

                <input type="date"
                       name="fecha_fin"
                       class="form-control"
                       value="{{ old('fecha_fin') }}"
                       required>

                @error('fecha_fin')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            La reserva se registrará como activa. El sistema comprobará
            que el asiento esté disponible y que el horario corresponda
            a la ruta contratada.
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                Registrar reserva
            </button>

            <a href="{{ route('reservas.index') }}"
               class="btn btn-outline-secondary">
                Cancelar
            </a>
        </div>

    </form>
</div>

@endsection
