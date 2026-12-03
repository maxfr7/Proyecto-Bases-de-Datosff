
@extends('layouts.app')

@section('title', 'Registrar fotografía')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Registrar fotografía</h3>
        <p class="text-secondary mb-0">Agregar una fotografía a un bus o trabajador.</p>
    </div>

    <a href="{{ route('fotografias.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card stat-card p-4">

    <form action="{{ route('fotografias.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-semibold">Tipo de propietario</label>

                <select name="tipo_propietario" id="tipo_propietario"
                    class="form-select @error('tipo_propietario') is-invalid @enderror" required>
                    <option value="">Seleccione el propietario</option>
                    <option value="bus" {{ old('tipo_propietario') == 'bus' ? 'selected' : '' }}>Bus</option>
                    <option value="conductor" {{ old('tipo_propietario') == 'conductor' ? 'selected' : '' }}>Conductor</option>
                    <option value="tripulante" {{ old('tipo_propietario') == 'tripulante' ? 'selected' : '' }}>Tripulante</option>
                </select>

                @error('tipo_propietario')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Propietario</label>

                <select name="id_propietario" id="id_propietario"
                    class="form-select @error('id_propietario') is-invalid @enderror" required disabled>

                    <option value="">Primero seleccione el tipo</option>

                    <optgroup label="Buses" id="grupo_buses" hidden>
                        @foreach($buses as $bus)
                            <option value="{{ $bus->id_bus }}"
                                data-tipo="bus"
                                {{ old('tipo_propietario') == 'bus' && old('id_propietario') == $bus->id_bus ? 'selected' : '' }}>
                                {{ $bus->placa }}
                            </option>
                        @endforeach
                    </optgroup>

                    <optgroup label="Conductores" id="grupo_conductores" hidden>
                        @foreach($conductores as $conductor)
                            <option value="{{ $conductor->id_conductor }}"
                                data-tipo="conductor"
                                {{ old('tipo_propietario') == 'conductor' && old('id_propietario') == $conductor->id_conductor ? 'selected' : '' }}>
                                {{ $conductor->nombre }}
                            </option>
                        @endforeach
                    </optgroup>

                    <optgroup label="Tripulantes" id="grupo_tripulantes" hidden>
                        @foreach($tripulantes as $tripulante)
                            <option value="{{ $tripulante->id_tripulante }}"
                                data-tipo="tripulante"
                                {{ old('tipo_propietario') == 'tripulante' && old('id_propietario') == $tripulante->id_tripulante ? 'selected' : '' }}>
                                {{ $tripulante->nombre }}
                            </option>
                        @endforeach
                    </optgroup>
                </select>

                @error('id_propietario')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label fw-semibold">Descripción</label>
                <input type="text" name="descripcion"
                    class="form-control @error('descripcion') is-invalid @enderror"
                    value="{{ old('descripcion') }}"
                    maxlength="150"
                    placeholder="Ej. Fotografía frontal del bus">

                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label fw-semibold">Fotografía</label>
                <input type="file" name="archivo"
                    class="form-control @error('archivo') is-invalid @enderror"
                    accept="image/jpeg,image/png"
                    required>

                <small class="text-secondary">Formatos permitidos: JPG, JPEG y PNG. Máximo 5 MB.</small>

                @error('archivo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <div class="form-check">
                    <input type="checkbox" name="es_principal" value="1"
                        class="form-check-input" id="es_principal"
                        {{ old('es_principal') ? 'checked' : '' }}>

                    <label class="form-check-label" for="es_principal">
                        Marcar como fotografía principal
                    </label>
                </div>
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('fotografias.index') }}" class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar fotografía
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const tipo = document.getElementById('tipo_propietario');
    const propietario = document.getElementById('id_propietario');

    const grupos = {
        bus: document.getElementById('grupo_buses'),
        conductor: document.getElementById('grupo_conductores'),
        tripulante: document.getElementById('grupo_tripulantes')
    };

    function actualizarPropietarios() {
        const seleccionado = tipo.value;

        propietario.value = '';

        Object.values(grupos).forEach(grupo => {
            grupo.hidden = true;
        });

        if (seleccionado && grupos[seleccionado]) {
            grupos[seleccionado].hidden = false;
            propietario.disabled = false;
        } else {
            propietario.disabled = true;
        }
    }

    tipo.addEventListener('change', actualizarPropietarios);

    actualizarPropietarios();

    // Restaurar el propietario seleccionado si hubo errores de validación.
    propietario.value = @json(old('id_propietario', ''));
});
</script>

@endsection
