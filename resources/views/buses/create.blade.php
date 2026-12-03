
@extends('layouts.app')

@section('title', 'Registrar bus')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Registrar bus</h3>
        <p class="text-secondary mb-0">
            Ingresa la información del nuevo vehículo.
        </p>
    </div>

    <a href="{{ route('buses.index') }}"
       class="btn btn-outline-secondary">
        Volver
    </a>
</div>

<div class="card stat-card p-4">

    <form method="POST" action="{{ route('buses.store') }}">
        @csrf

        <h5 class="fw-bold mb-3">Información del vehículo</h5>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Placa *</label>
                <input
                    type="text"
                    name="placa"
                    class="form-control"
                    value="{{ old('placa') }}"
                    maxlength="15"
                    required
                >
                @error('placa')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Año</label>
                <input
                    type="number"
                    name="anio"
                    class="form-control"
                    value="{{ old('anio') }}"
                    min="1950"
                    max="{{ date('Y') }}"
                >
                @error('anio')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Marca *</label>
                <select
                    name="id_marca_bus"
                    id="marca"
                    class="form-select"
                    required
                >
                    <option value="">Selecciona una marca</option>

                    @foreach($marcas as $marca)
                        <option
                            value="{{ $marca->id_marca_bus }}"
                            @selected(old('id_marca_bus') == $marca->id_marca_bus)
                        >
                            {{ $marca->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('id_marca_bus')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Modelo *</label>
                <select
                    name="id_modelo_bus"
                    id="modelo"
                    class="form-select"
                    required
                    disabled
                >
                    <option value="">Primero selecciona una marca</option>
                </select>
                @error('id_modelo_bus')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Número de asientos *</label>
                <input
                    type="number"
                    name="numero_asientos"
                    class="form-control"
                    value="{{ old('numero_asientos') }}"
                    min="1"
                    max="255"
                    required
                >
                @error('numero_asientos')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Estado *</label>
                <select
                    name="id_estado_bus"
                    class="form-select"
                    required
                >
                    <option value="">Selecciona un estado</option>

                    @foreach($estados as $estado)
                        <option
                            value="{{ $estado->id_estado_bus }}"
                            @selected(old('id_estado_bus', 1) == $estado->id_estado_bus)
                        >
                            {{ $estado->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('id_estado_bus')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('buses.index') }}"
               class="btn btn-light">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                Guardar bus
            </button>
        </div>

    </form>

</div>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {

    const marca = document.getElementById('marca');
    const modelo = document.getElementById('modelo');

    async function cargarModelos(idMarca, modeloSeleccionado = '') {

        modelo.innerHTML = '<option value="">Cargando modelos...</option>';
        modelo.disabled = true;

        if (!idMarca) {
            modelo.innerHTML = '<option value="">Primero selecciona una marca</option>';
            return;
        }

        try {
            const url = @json(route('buses.modelos', ['id' => '__ID__']));

            const respuesta = await fetch(
                url.replace('__ID__', encodeURIComponent(idMarca))
            );

            if (!respuesta.ok) {
                throw new Error('No se pudieron cargar los modelos.');
            }

            const modelos = await respuesta.json();

            modelo.innerHTML = '<option value="">Selecciona un modelo</option>';

            modelos.forEach(function (item) {
                const opcion = document.createElement('option');
                opcion.value = item.id_modelo_bus;
                opcion.textContent = item.nombre;

                if (String(item.id_modelo_bus) === String(modeloSeleccionado)) {
                    opcion.selected = true;
                }

                modelo.appendChild(opcion);
            });

            modelo.disabled = modelos.length === 0;

            if (modelos.length === 0) {
                modelo.innerHTML = '<option value="">No hay modelos para esta marca</option>';
            }

        } catch (error) {
            modelo.innerHTML = '<option value="">Error al cargar modelos</option>';
            console.error(error);
        }
    }

    marca.addEventListener('change', function () {
        cargarModelos(this.value);
    });

    const marcaAnterior = @json(old('id_marca_bus'));
    const modeloAnterior = @json(old('id_modelo_bus'));

    if (marcaAnterior) {
        marca.value = marcaAnterior;
        cargarModelos(marcaAnterior, modeloAnterior);
    }
});
</script>
