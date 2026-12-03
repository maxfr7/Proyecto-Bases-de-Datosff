
@extends('layouts.app')

@section('title', 'Registrar ruta')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Registrar ruta</h3>
        <p class="text-secondary mb-0">
            Ingresa los datos de la nueva ruta.
        </p>
    </div>

    <a href="{{ route('rutas.index') }}"
       class="btn btn-outline-secondary">
        Volver
    </a>
</div>

<div class="card stat-card p-4">

    <form method="POST" action="{{ route('rutas.store') }}">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Nombre de la ruta *</label>
                <input
                    type="text"
                    name="nombre"
                    class="form-control"
                    value="{{ old('nombre') }}"
                    maxlength="100"
                    required
                >
                @error('nombre')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tipo de servicio *</label>
                <select name="id_tipo_servicio"
                        class="form-select"
                        required>
                    <option value="">Selecciona un servicio</option>

                    @foreach($tiposServicio as $tipo)
                        <option value="{{ $tipo->id_tipo_servicio }}"
                            @selected(old('id_tipo_servicio') == $tipo->id_tipo_servicio)>
                            {{ $tipo->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('id_tipo_servicio')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Punto de origen *</label>
                <input
                    type="text"
                    name="punto_origen"
                    class="form-control"
                    value="{{ old('punto_origen') }}"
                    maxlength="150"
                    required
                >
                @error('punto_origen')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Punto de destino *</label>
                <input
                    type="text"
                    name="punto_destino"
                    class="form-control"
                    value="{{ old('punto_destino') }}"
                    maxlength="150"
                    required
                >
                @error('punto_destino')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Escuela</label>
                <select name="id_escuela" class="form-select">
                    <option value="">Sin escuela asignada</option>

                    @foreach($escuelas as $escuela)
                        <option value="{{ $escuela->id_escuela }}"
                            @selected(old('id_escuela') == $escuela->id_escuela)>
                            {{ $escuela->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('id_escuela')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
                <small class="text-secondary">
                    Este campo es opcional.
                </small>
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('rutas.index') }}" class="btn btn-light">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                Guardar ruta
            </button>
        </div>

    </form>

</div>

@endsection
