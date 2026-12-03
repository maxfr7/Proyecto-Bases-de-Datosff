v
@extends('layouts.cliente')

@section('titulo', 'Agregar estudiante')

@section('contenido')

<div class="mb-4">
    <a href="{{ route('cliente.contratos.ver', $contrato->id_contrato) }}"
       class="text-decoration-none text-secondary">
        <i class="bi bi-arrow-left"></i> Volver al contrato
    </a>

    <h3 class="fw-bold mt-3 mb-1">
        <i class="bi bi-person-plus me-2"></i>
        Agregar estudiante al contrato
    </h3>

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

<div class="card border-0 shadow-sm"
     style="border-radius: 15px;">

    <div class="card-body p-4">

        <form method="POST"
              action="{{ route('cliente.contratos.detalle.guardar', $contrato->id_contrato) }}">

            @csrf

            <div class="row g-3">

                {{-- Estudiante --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Estudiante *
                    </label>

                    <select name="id_estudiante"
                            class="form-select"
                            required>
                        <option value="">Seleccionar estudiante</option>

                        @foreach($estudiantes as $estudiante)
                            <option value="{{ $estudiante->id_estudiante }}"
                                {{ old('id_estudiante') == $estudiante->id_estudiante ? 'selected' : '' }}>
                                {{ $estudiante->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tarifa --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Tarifa *
                    </label>

                    <select name="id_tarifa"
                            class="form-select"
                            required>
                        <option value="">Seleccionar tarifa</option>

                        @foreach($tarifas as $tarifa)
                            <option value="{{ $tarifa->id_tarifa }}"
                                {{ old('id_tarifa') == $tarifa->id_tarifa ? 'selected' : '' }}>
                                {{ $tarifa->ruta }}
                                - {{ $tarifa->modalidad }}
                                - L. {{ number_format($tarifa->precio, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Cantidad de períodos --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Cantidad de períodos *
                    </label>

                    <input type="number"
                           name="cantidad_periodos"
                           class="form-control"
                           min="1"
                           value="{{ old('cantidad_periodos', 1) }}"
                           required>
                </div>

                {{-- Fecha de inicio --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Fecha de inicio *
                    </label>

                    <input type="date"
                           name="fecha_inicio"
                           class="form-control"
                           min="{{ $contrato->fecha_inicio }}"
                           max="{{ $contrato->fecha_fin }}"
                           value="{{ old('fecha_inicio') }}"
                           required>
                </div>

                {{-- Fecha de finalización --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Fecha de finalización *
                    </label>

                    <input type="date"
                           name="fecha_fin"
                           class="form-control"
                           min="{{ $contrato->fecha_inicio }}"
                           max="{{ $contrato->fecha_fin }}"
                           value="{{ old('fecha_fin') }}"
                           required>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    Agregar estudiante
                </button>

                <a href="{{ route('cliente.contratos.ver', $contrato->id_contrato) }}"
                   class="btn btn-outline-secondary ms-2">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
