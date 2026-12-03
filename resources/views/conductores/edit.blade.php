
@extends('layouts.app')

@section('title', 'Editar conductor')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Editar conductor</h3>
        <p class="text-secondary mb-0">
            Modifica la información del conductor.
        </p>
    </div>

    <a href="{{ route('conductores.index') }}"
       class="btn btn-outline-secondary">
        Volver
    </a>
</div>

<div class="card stat-card p-4">

    <form method="POST"
          action="{{ route('conductores.update', $conductor->id_conductor) }}">

        @csrf
        @method('PUT')

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Primer nombre *</label>
                <input type="text" name="nombre1" class="form-control"
                       value="{{ old('nombre1', $conductor->nombre1) }}" required>
                @error('nombre1') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Segundo nombre</label>
                <input type="text" name="nombre2" class="form-control"
                       value="{{ old('nombre2', $conductor->nombre2) }}">
                @error('nombre2') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Primer apellido *</label>
                <input type="text" name="apellido1" class="form-control"
                       value="{{ old('apellido1', $conductor->apellido1) }}" required>
                @error('apellido1') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Segundo apellido</label>
                <input type="text" name="apellido2" class="form-control"
                       value="{{ old('apellido2', $conductor->apellido2) }}">
                @error('apellido2') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control"
                       value="{{ old('telefono', $conductor->telefono) }}">
                @error('telefono') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Número de licencia *</label>
                <input type="text" name="numero_licencia" class="form-control"
                       value="{{ old('numero_licencia', $conductor->numero_licencia) }}" required>
                @error('numero_licencia') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tipo de licencia *</label>
                <select name="id_tipo_licencia" class="form-select" required>
                    <option value="">Selecciona un tipo</option>

                    @foreach($tiposLicencia as $tipo)
                        <option value="{{ $tipo->id_tipo_licencia }}"
                            @selected(old('id_tipo_licencia', $conductor->id_tipo_licencia) == $tipo->id_tipo_licencia)>
                            {{ $tipo->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('id_tipo_licencia') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Vencimiento de licencia *</label>
                <input type="date" name="vencimiento_licencia" class="form-control"
                       value="{{ old('vencimiento_licencia', $conductor->vencimiento_licencia) }}" required>
                @error('vencimiento_licencia') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('trabajadores.index') }}" class="btn btn-light">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Actualizar conductor
            </button>
        </div>

    </form>
</div>

@endsection
