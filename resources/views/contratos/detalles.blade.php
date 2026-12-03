
@extends('layouts.app')

@section('title', 'Detalles del contrato')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">
            Contrato #{{ $contrato->id_contrato }}
        </h3>
        <p class="text-secondary mb-0">
            Cliente: {{ $contrato->nombre_cliente }}
        </p>
    </div>

    <a href="{{ route('contratos.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
        Volver
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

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

{{-- Información del contrato --}}
<div class="card stat-card p-4 mb-4">
    <h5 class="fw-bold mb-3">Información del contrato</h5>

    <div class="row">
        <div class="col-md-4 mb-3">
            <small class="text-secondary">Cliente</small>
            <div class="fw-semibold">
                {{ $contrato->nombre_cliente }}
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <small class="text-secondary">Fecha de inicio</small>
            <div class="fw-semibold">
                {{ $contrato->fecha_inicio }}
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <small class="text-secondary">Fecha de finalización</small>
            <div class="fw-semibold">
                {{ $contrato->fecha_fin }}
            </div>
        </div>
    </div>

    <div>
        <small class="text-secondary">Estado</small>
        <div>
            @if($contrato->estado == 'activo')
                <span class="badge bg-success">Activo</span>
            @elseif($contrato->estado == 'finalizado')
                <span class="badge bg-secondary">Finalizado</span>
            @else
                <span class="badge bg-danger">Cancelado</span>
            @endif
        </div>
    </div>
</div>

{{-- Formulario para agregar estudiantes --}}
@if($contrato->estado == 'activo')
<div class="card stat-card p-4 mb-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-person-plus"></i>
        Agregar estudiante al contrato
    </h5>

    <form action="{{ route('contratos.detalles.agregar', $contrato->id_contrato) }}"
          method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">
                    Estudiante *
                </label>

                <select name="id_estudiante" class="form-select" required>
                    <option value="">Seleccionar estudiante</option>

                    @foreach($estudiantes as $estudiante)
                        <option value="{{ $estudiante->id_estudiante }}"
                            {{ old('id_estudiante') == $estudiante->id_estudiante ? 'selected' : '' }}>
                            {{ $estudiante->nombre_completo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">
                    Tarifa *
                </label>

                <select name="id_tarifa" class="form-select" required>
                    <option value="">Seleccionar tarifa</option>

                    @foreach($tarifas as $tarifa)
                        <option value="{{ $tarifa->id_tarifa }}"
                            {{ old('id_tarifa') == $tarifa->id_tarifa ? 'selected' : '' }}>
                            {{ $tarifa->nombre_ruta }}
                            - {{ $tarifa->nombre_modalidad }}
                            - L. {{ number_format($tarifa->precio, 2) }}
                            (Desde: {{ $tarifa->vigente_desde }}
                            @if($tarifa->vigente_hasta)
                                hasta: {{ $tarifa->vigente_hasta }}
                            @else
                                - sin fecha de cierre
                            @endif
                            )
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">
                    Cantidad de períodos *
                </label>

                <input type="number"
                       name="cantidad_periodos"
                       class="form-control"
                       step="0.01"
                       min="0.01"
                       value="{{ old('cantidad_periodos', 1) }}"
                       required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">
                    Fecha de inicio *
                </label>

                <input type="date"
                       name="fecha_inicio"
                       class="form-control"
                       min="{{ $contrato->fecha_inicio }}"
                       max="{{ $contrato->fecha_fin }}"
                       value="{{ old('fecha_inicio', $contrato->fecha_inicio) }}"
                       required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">
                    Fecha de finalización *
                </label>

                <input type="date"
                       name="fecha_fin"
                       class="form-control"
                       min="{{ $contrato->fecha_inicio }}"
                       max="{{ $contrato->fecha_fin }}"
                       value="{{ old('fecha_fin', $contrato->fecha_fin) }}"
                       required>
            </div>

        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Agregar estudiante
        </button>

    </form>
</div>
@endif

{{-- Estudiantes agregados --}}
<div class="card stat-card p-4">

    <h5 class="fw-bold mb-3">
        Estudiantes del contrato
    </h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Ruta</th>
                    <th>Modalidad</th>
                    <th>Precio</th>
                    <th>Períodos</th>
                    <th>Subtotal</th>
                    <th>Vigencia</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($detalles as $detalle)
                    <tr>
                        <td class="fw-semibold">
                            {{ $detalle->nombre_estudiante }}
                            @if($detalle->activo)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-secondary">Dado de baja</span>
                            @endif
                        </td>

                        <td>{{ $detalle->nombre_ruta }}</td>

                        <td>{{ $detalle->nombre_modalidad }}</td>

                        <td>
                            L. {{ number_format($detalle->precio_acordado, 2) }}
                        </td>

                        <td>{{ $detalle->cantidad_periodos }}</td>

                        <td class="fw-semibold">
                            L. {{ number_format($detalle->subtotal, 2) }}
                        </td>

                        <td>
                            {{ $detalle->fecha_inicio }}
                            <br>
                            <small class="text-secondary">
                                hasta {{ $detalle->fecha_fin }}
                            </small>
                        </td>

                        <td>
                            <a href="{{ route('contratos.detalles.editar', [
                                $contrato->id_contrato,
                                $detalle->id_detalle
                            ]) }}"
                            class="btn btn-sm btn-outline-primary"
                            title="Editar detalle">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('contratos.detalles.eliminar', [
                                $contrato->id_contrato,
                                $detalle->id_detalle
                            ]) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('¿Seguro que deseas quitar este estudiante del contrato?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Eliminar detalle">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8"
                            class="text-center text-secondary py-4">
                            Todavía no hay estudiantes agregados.
                        </td>
                    </tr>

                @endforelse
            </tbody>

            <tfoot>
                <tr>
                    <td colspan="5" class="text-end fw-bold">
                        TOTAL DEL CONTRATO:
                    </td>

                    <td colspan="2" class="fw-bold text-primary">
                        L. {{ number_format($total, 2) }}
                    </td>
                </tr>
            </tfoot>

        </table>
    </div>

</div>

@endsection
