
@extends('layouts.app')

@section('title', 'Trabajadores')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Trabajadores</h3>
        <p class="text-secondary mb-0">
            Administración de conductores y niñeras
        </p>
    </div>


</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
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

{{-- BUSCADOR --}}
<div class="card stat-card p-3 mb-4">
    <form action="{{ route('trabajadores.index') }}" method="GET"
          class="row g-2">
        <div class="col-md-6">
            <input type="text" name="buscar" class="form-control"
                   placeholder="Buscar trabajador por nombre o teléfono..."
                   value="{{ $buscar }}">
        </div>

        <div class="col-auto">
            <button class="btn btn-primary">
                <i class="bi bi-search"></i> Buscar
            </button>
        </div>

        <div class="col-auto">
            <a href="{{ route('trabajadores.index') }}"
               class="btn btn-outline-secondary">
                Limpiar
            </a>
        </div>
    </form>
</div>

{{-- CONDUCTORES --}}
<div class="card stat-card p-4 mb-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-person-badge me-2"></i>
                Conductores
            </h4>
            <small class="text-secondary">
                Conductores registrados en el sistema
            </small>
        </div>

        <a href="{{ route('conductores.create') }}"
           class="btn btn-outline-primary">
            <i class="bi bi-plus-lg"></i>
            Nuevo conductor
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Conductor</th>
                    <th>Teléfono</th>
                    <th>Licencia</th>
                    <th>Vencimiento</th>
                    <th>Expediente documental</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($conductores as $conductor)
                    <tr>
                        <td>{{ $conductor->id_conductor }}</td>
                        <td class="fw-semibold">
                            {{ $conductor->nombre_completo }}
                        </td>
                        <td>{{ $conductor->telefono ?? 'No registrado' }}</td>
                        <td>{{ $conductor->numero_licencia }}</td>
                        <td>{{ $conductor->vencimiento_licencia }}</td>
                        <td style="min-width: 190px;">
                            @php
                                $porcentaje = $conductor->documentos_requeridos > 0
                                    ? ($conductor->documentos_vigentes / $conductor->documentos_requeridos) * 100
                                    : 0;
                            @endphp

                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">
                                    {{ $conductor->documentos_vigentes }}/{{ $conductor->documentos_requeridos }}
                                </small>

                                @if($conductor->documentos_en_regla)
                                    <span class="badge bg-success">En regla</span>
                                @else
                                    <span class="badge bg-warning text-dark">Incompleto</span>
                                @endif
                            </div>

                            <div class="progress" style="height: 7px;">
                                <div class="progress-bar
                                    {{ $conductor->documentos_en_regla ? 'bg-success' : 'bg-warning' }}"
                                    style="width: {{ $porcentaje }}%">
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($conductor->activo)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('conductores.edit', $conductor->id_conductor) }}"
                               class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                action="{{ route('conductores.destroy', $conductor->id_conductor) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('¿Seguro que deseas eliminar este conductor?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">
                            No se encontraron conductores.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="text-secondary">
        Total de conductores: {{ count($conductores) }}
    </div>
</div>

{{-- NIÑERAS --}}
<div class="card stat-card p-4">
   <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">
            <i class="bi bi-person-hearts me-2"></i>
            Niñeras
        </h4>
        <small class="text-secondary">
            Personal de acompañamiento de los estudiantes
        </small>
        </div>
        <a href="{{ route('tripulantes.create') }}"
            class="btn btn-primary">
                <i class="bi bi-plus-lg"></i>
            Nueva niñera
        </a>
      </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Niñera</th>
                    <th>Teléfono</th>
                    <th>Nivel académico</th>
                    <th>Fecha de nacimiento</th>
                    <th>Estado</th>
                    <th>Expediente documental</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tripulantes as $tripulante)
                    <tr>
                        <td>{{ $tripulante->id_tripulante }}</td>

                        <td class="fw-semibold">
                            {{ $tripulante->nombre_completo }}
                        </td>

                        <td>{{ $tripulante->telefono ?? 'No registrado' }}</td>

                        <td>
                            {{ $tripulante->nivel_academico ?? 'No registrado' }}
                        </td>

                        <td>{{ $tripulante->fecha_nacimiento }}</td>

                        <td>
                            @if($tripulante->activo)
                                <span class="badge bg-success">Activa</span>
                            @else
                                <span class="badge bg-danger">Inactiva</span>
                            @endif
                        </td>
                        <td style="min-width: 190px;">
                            @php
                                $porcentaje = $tripulante->documentos_requeridos > 0
                                    ? ($tripulante->documentos_vigentes / $tripulante->documentos_requeridos) * 100
                                    : 0;
                            @endphp

                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">
                                    {{ $tripulante->documentos_vigentes }}/{{ $tripulante->documentos_requeridos }}
                                </small>

                                @if($tripulante->documentos_en_regla)
                                    <span class="badge bg-success">En regla</span>
                                @else
                                    <span class="badge bg-warning text-dark">Incompleto</span>
                                @endif
                            </div>

                            <div class="progress" style="height: 7px;">
                                <div class="progress-bar
                                    {{ $tripulante->documentos_en_regla ? 'bg-success' : 'bg-warning' }}"
                                    style="width: {{ $porcentaje }}%">
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('tripulantes.edit', $tripulante->id_tripulante) }}"
                               class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                action="{{ route('tripulantes.estado', $tripulante->id_tripulante) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-secondary"
                                        onclick="return confirm('¿Deseas cambiar el estado de esta niñera?')">
                                    <i class="bi bi-arrow-repeat"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">
                            No se encontraron niñeras.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="text-secondary">
        Total de niñeras: {{ count($tripulantes) }}
    </div>
</div>

@endsection
