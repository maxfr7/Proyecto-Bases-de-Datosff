
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Registrar conductor</h2>
            <p class="text-muted">Ingresa los datos del nuevo conductor.</p>
        </div>

        <a href="{{ route('conductores.index') }}"
           class="btn btn-outline-secondary">
            Volver
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('conductores.store') }}">
                @csrf

                <h5 class="fw-bold mb-3">Información personal</h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Primer nombre *</label>
                        <input type="text" name="nombre1"
                               class="form-control"
                               value="{{ old('nombre1') }}" required>
                        @error('nombre1')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Segundo nombre</label>
                        <input type="text" name="nombre2"
                               class="form-control"
                               value="{{ old('nombre2') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Primer apellido *</label>
                        <input type="text" name="apellido1"
                               class="form-control"
                               value="{{ old('apellido1') }}" required>
                        @error('apellido1')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Segundo apellido</label>
                        <input type="text" name="apellido2"
                               class="form-control"
                               value="{{ old('apellido2') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono"
                               class="form-control"
                               value="{{ old('telefono') }}">
                    </div>

                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Información de licencia</h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Número de licencia *</label>
                        <input type="text" name="numero_licencia"
                               class="form-control"
                               value="{{ old('numero_licencia') }}" required>
                        @error('numero_licencia')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tipo de licencia *</label>
                        <select name="id_tipo_licencia"
                                class="form-select" required>
                            <option value="">Selecciona un tipo</option>

                            @foreach($tiposLicencia as $tipo)
                                <option value="{{ $tipo->id_tipo_licencia }}"
                                    @selected(old('id_tipo_licencia') == $tipo->id_tipo_licencia)>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_tipo_licencia')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Vencimiento de licencia *</label>
                        <input type="date" name="vencimiento_licencia"
                               class="form-control"
                               value="{{ old('vencimiento_licencia') }}"
                               required>
                        @error('vencimiento_licencia')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('trabajadores.index') }}"
                       class="btn btn-light">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Guardar conductor
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
