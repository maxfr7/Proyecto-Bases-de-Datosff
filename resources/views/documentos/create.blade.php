
@extends('layouts.app')

@section('title', 'Registrar documento')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Registrar documento</h3>
        <p class="text-secondary mb-0">
            Agregar un documento al expediente del personal
        </p>
    </div>

    <a href="{{ route('documentos.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Volver
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Revisa los siguientes errores:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card stat-card p-4">

    <form action="{{ route('documentos.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="row g-3">

            {{-- Tipo de personal --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Tipo de personal
                </label>

                <select name="tipo_personal"
                        id="tipo_personal"
                        class="form-select"
                        required>

                    <option value="">Seleccionar personal</option>

                    <option value="conductor"
                        {{ old('tipo_personal') == 'conductor' ? 'selected' : '' }}>
                        Conductor
                    </option>

                    <option value="tripulante"
                        {{ old('tipo_personal') == 'tripulante' ? 'selected' : '' }}>
                        Tripulante
                    </option>

                </select>
            </div>

            {{-- Trabajador --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Trabajador
                </label>

                <select name="id_personal"
                        id="id_personal"
                        class="form-select"
                        required
                        disabled>

                    <option value="">Selecciona primero el tipo de personal</option>

                    <optgroup label="Conductores" id="grupo_conductores">
                        @foreach($conductores as $conductor)
                            <option value="{{ $conductor->id_conductor }}"
                                    data-tipo="conductor">
                                {{ $conductor->nombre }}
                            </option>
                        @endforeach
                    </optgroup>

                    <optgroup label="Tripulantes" id="grupo_tripulantes">
                        @foreach($tripulantes as $tripulante)
                            <option value="{{ $tripulante->id_tripulante }}"
                                    data-tipo="tripulante">
                                {{ $tripulante->nombre }}
                            </option>
                        @endforeach
                    </optgroup>

                </select>
            </div>

            {{-- Tipo de documento --}}
            <div class="col-md-12">
                <label class="form-label fw-semibold">
                    Tipo de documento
                </label>

                <select name="id_tipo_documento"
                        id="id_tipo_documento"
                        class="form-select"
                        required>

                    <option value="">Seleccionar documento</option>

                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo->id_tipo_documento }}"
                                data-ambito="{{ $tipo->ambito }}"
                                {{ old('id_tipo_documento') == $tipo->id_tipo_documento ? 'selected' : '' }}>
                            {{ $tipo->nombre }}
                            ({{ ucfirst($tipo->ambito) }})
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- Fecha de emisión --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Fecha de emisión
                </label>

                <input type="date"
                       name="fecha_emision"
                       class="form-control"
                       value="{{ old('fecha_emision') }}">
            </div>

            {{-- Fecha de vencimiento --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Fecha de vencimiento
                </label>

                <input type="date"
                       name="fecha_vencimiento"
                       class="form-control"
                       value="{{ old('fecha_vencimiento') }}">
            </div>

            {{-- Archivo --}}
            <div class="col-md-12">
                <label class="form-label fw-semibold">
                    Archivo del documento
                </label>

                <input type="file"
                       name="archivo"
                       class="form-control"
                       accept=".pdf,.jpg,.jpeg,.png"
                       required>

                <small class="text-secondary">
                    Formatos permitidos: PDF, JPG y PNG. Máximo 5 MB.
                </small>
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('documentos.index') }}"
               class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Guardar documento
            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {

    const tipoPersonal = document.getElementById('tipo_personal');
    const personal = document.getElementById('id_personal');
    const tipoDocumento = document.getElementById('id_tipo_documento');

    const grupoConductores = document.getElementById('grupo_conductores');
    const grupoTripulantes = document.getElementById('grupo_tripulantes');

    const valorPersonal = @json(old('id_personal', ''));

    function actualizarPersonal() {

        const tipo = tipoPersonal.value;

        // Mostrar el grupo correspondiente
        grupoConductores.hidden = tipo !== 'conductor';
        grupoTripulantes.hidden = tipo !== 'tripulante';

        // Habilitar o deshabilitar el select
        personal.disabled = !tipo;

        // Reiniciar selección
        personal.value = '';

        personal.options[0].textContent = tipo
            ? 'Seleccionar trabajador'
            : 'Selecciona primero el tipo de personal';

        // Recuperar selección anterior si corresponde
        if (valorPersonal && tipo) {
            const opcion = personal.querySelector(
                `option[data-tipo="${tipo}"][value="${valorPersonal}"]`
            );

            if (opcion) {
                personal.value = valorPersonal;
            }
        }
    }

    function actualizarDocumentos() {

        const tipo = tipoPersonal.value;

        tipoDocumento.querySelectorAll('option[data-ambito]').forEach(option => {

            const ambito = option.dataset.ambito;

            option.hidden = !(
                ambito === 'ambos' ||
                ambito === tipo
            );
        });

        const seleccionado = tipoDocumento.selectedOptions[0];

        if (seleccionado && seleccionado.hidden) {
            tipoDocumento.value = '';
        }
    }

    tipoPersonal.addEventListener('change', function () {
        actualizarPersonal();
        actualizarDocumentos();
    });

    actualizarPersonal();
    actualizarDocumentos();

});

</script>
@endpush
