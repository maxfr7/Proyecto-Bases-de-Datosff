
@extends('layouts.app')

@section('title', 'Editar detalle')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Editar detalle del contrato</h3>
    <p class="text-secondary mb-0">
        Contrato #{{ $contrato->id_contrato }}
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

    <div class="mb-3">
        <label class="form-label fw-semibold">Estudiante</label>
        <input type="text"
               class="form-control"
               value="{{ $detalle->nombre_estudiante }}"
               disabled>
    </div>

    <form action="{{ route('contratos.detalles.actualizar', [
        $contrato->id_contrato,
        $detalle->id_detalle
    ]) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Tarifa *</label>

            <select name="id_tarifa" class="form-select" required>
                @foreach($tarifas as $tarifa)
                    <option value="{{ $tarifa->id_tarifa }}"
                        {{ old('id_tarifa', $detalle->id_tarifa) == $tarifa->id_tarifa ? 'selected' : '' }}>
                        {{ $tarifa->nombre_ruta }}
                        - {{ $tarifa->nombre_modalidad }}
                        - L. {{ number_format($tarifa->precio, 2) }}
                    </option>
                @endforeach
            </select>

            @error('id_tarifa')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Cantidad de períodos *
            </label>

            <input type="number"
                   name="cantidad_periodos"
                   class="form-control"
                   step="0.01"
                   min="0.01"
                   value="{{ old('cantidad_periodos', $detalle->cantidad_periodos) }}"
                   required>

            @error('cantidad_periodos')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Fecha de inicio *</label>

                <input type="date"
                       name="fecha_inicio"
                       class="form-control"
                       min="{{ $contrato->fecha_inicio }}"
                       max="{{ $contrato->fecha_fin }}"
                       value="{{ old('fecha_inicio', $detalle->fecha_inicio) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Fecha de finalización *</label>

                <input type="date"
                       name="fecha_fin"
                       class="form-control"
                       min="{{ $contrato->fecha_inicio }}"
                       max="{{ $contrato->fecha_fin }}"
                       value="{{ old('fecha_fin', $detalle->fecha_fin) }}"
                       required>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                Guardar cambios
            </button>

            <a href="{{ route('contratos.detalles', $contrato->id_contrato) }}"
               class="btn btn-outline-secondary">
                Cancelar
            </a>
        </div>

    </form>
</div>

@endsection
