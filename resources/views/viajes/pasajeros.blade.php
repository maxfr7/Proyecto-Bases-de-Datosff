
@extends('layouts.app')

@section('title', 'Pasajeros del viaje')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Pasajeros del viaje</h3>
        <p class="text-secondary mb-0">
            Consulta los estudiantes y sus registros de abordaje.
        </p>
    </div>

    <a href="{{ route('rutas.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card stat-card p-4 mb-4">
    <div class="row">
        <div class="col-md-3 mb-3">
            <small class="text-secondary">Ruta</small>
            <h6 class="fw-bold mb-0">{{ $viaje->ruta }}</h6>
        </div>

        <div class="col-md-3 mb-3">
            <small class="text-secondary">Fecha</small>
            <h6 class="fw-bold mb-0">
                {{ date('d/m/Y', strtotime($viaje->fecha)) }}
            </h6>
        </div>

        <div class="col-md-3 mb-3">
            <small class="text-secondary">Horario</small>
            <h6 class="fw-bold mb-0">
                {{ $viaje->hora_salida }} - {{ $viaje->hora_llegada }}
            </h6>
        </div>

        <div class="col-md-3 mb-3">
            <small class="text-secondary">Bus</small>
            <h6 class="fw-bold mb-0">{{ $viaje->placa }}</h6>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">

    <!-- Total de pasajeros -->
    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Total pasajeros</p>
                    <h3 class="fw-bold mb-0">{{ $totalPasajeros }}</h3>
                </div>
                <i class="bi bi-people fs-2 text-primary"></i>
            </div>
        </div>
    </div>

    <!-- Estudiantes que abordaron -->
    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Abordaron</p>
                    <h3 class="fw-bold mb-0">{{ $abordaron }}</h3>
                </div>
                <i class="bi bi-check-circle fs-2 text-success"></i>
            </div>
        </div>
    </div>

    <!-- Estudiantes pendientes -->
    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Pendientes</p>
                    <h3 class="fw-bold mb-0">{{ $pendientes }}</h3>
                </div>
                <i class="bi bi-clock fs-2 text-warning"></i>
            </div>
        </div>
    </div>

    <!-- Estudiantes que bajaron -->
    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Bajaron</p>
                    <h3 class="fw-bold mb-0">{{ $bajaron }}</h3>
                </div>
                <i class="bi bi-box-arrow-down-circle fs-2 text-info"></i>
            </div>
        </div>
    </div>

</div>

<div class="card stat-card p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Lista de pasajeros</h5>
            <p class="text-secondary mb-0">
                Total de estudiantes: {{ count($pasajeros) }}
            </p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Asiento</th>
                    <th>Estudiante</th>
                    <th>Tarjeta RFID</th>
                    <th>Estado</th>
                    <th>Hora de subida</th>
                    <th>Hora de bajada</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pasajeros as $pasajero)
                    <tr>
                        <td class="fw-bold">
                            {{ $pasajero->numero_asiento }}
                        </td>

                        <td>{{ $pasajero->estudiante }}</td>

                        <td>
                            {{ $pasajero->codigo_uid ?? 'Sin tarjeta' }}
                        </td>

                        <td>
                            @if($pasajero->hora_subida)
                                <span class="badge bg-success">
                                    Abordó
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    Sin abordar
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $pasajero->hora_subida
                                ? date('h:i A', strtotime($pasajero->hora_subida))
                                : '-' }}
                        </td>

                        <td>
                            {{ $pasajero->hora_bajada
                                ? date('h:i A', strtotime($pasajero->hora_bajada))
                                : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            No hay pasajeros con reservas activas para este viaje.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
