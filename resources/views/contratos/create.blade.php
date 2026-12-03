
@extends('layouts.app')

@section('title', 'Nuevo contrato')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Nuevo contrato</h3>
    <p class="text-secondary mb-0">
        Registra un nuevo contrato para un cliente.
    </p>
</div>

<div class="card stat-card p-4">

    <form action="{{ route('contratos.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Cliente *
            </label>

            <select name="id_cliente" class="form-select" required>
                <option value="">Selecciona un cliente</option>

                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id_cliente }}"
                        {{ old('id_cliente') == $cliente->id_cliente ? 'selected' : '' }}>
                        {{ $cliente->nombre_completo }}
                    </option>
                @endforeach
            </select>

            @error('id_cliente')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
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

            <div class="col-md-6 mb-3">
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
            El contrato se registrará inicialmente con estado activo.
            Después podrás agregar los estudiantes y sus tarifas.
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                Guardar contrato
            </button>

            <a href="{{ route('contratos.index') }}"
               class="btn btn-outline-secondary">
                Cancelar
            </a>
        </div>

    </form>
</div>

@endsection
