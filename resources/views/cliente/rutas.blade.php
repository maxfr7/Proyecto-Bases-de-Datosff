
@extends('layouts.cliente')

@section('titulo', 'Explorar rutas')

@section('estilos')
<style>
    .route-header {
        background: linear-gradient(120deg, #172554, #2563eb);
        color: white;
        padding: 30px;
        border-radius: 16px;
    }

    .route-card {
        border: 1px solid #e5e7eb;
        border-radius: 15px;
        transition: .2s;
    }

    .route-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,.08);
    }

    .route-icon {
        width: 48px;
        height: 48px;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        flex-shrink: 0;
    }

    .route-detail {
        background: #f8fafc;
        border-radius: 10px;
        padding: 12px;
    }

    .availability-box {
        background: #f8fafc;
        border-radius: 10px;
        padding: 15px;
    }
</style>
@endsection

@section('contenido')

<!-- Encabezado -->
<div class="route-header mb-4">
    <span class="badge bg-light text-primary mb-2">
        RUTAFÁCIL
    </span>

    <h2 class="fw-bold">Explora nuestras rutas</h2>

    <p class="mb-0">
        Encuentra opciones de transporte escolar para tus hijos
        y descubre nuevos servicios.
    </p>
</div>
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif
<!-- Buscador -->
<div class="card border-0 shadow-sm p-4 mb-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-search text-primary me-2"></i>
        Buscar rutas
    </h5>

    <form action="{{ route('cliente.rutas') }}" method="GET">

        <div class="row g-3">

            <!-- Fecha -->
            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    Fecha del servicio
                </label>

                <input
                    type="date"
                    name="fecha"
                    class="form-control"
                    value="{{ $fecha }}"
                    min="{{ date('Y-m-d') }}"
                    required
                >
            </div>

            <!-- Escuela -->
            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Escuela
                </label>

                <select name="escuela" class="form-select">
                    <option value="">Todas las escuelas</option>

                    @foreach($escuelas as $item)
                        <option value="{{ $item->id_escuela }}"
                            {{ (string)$escuela === (string)$item->id_escuela ? 'selected' : '' }}>
                            {{ $item->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Búsqueda -->
            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    Origen, destino o ruta
                </label>

                <input
                    type="text"
                    name="buscar"
                    class="form-control"
                    placeholder="Ej. Centro, Kennedy..."
                    value="{{ $buscar }}"
                >
            </div>

            <!-- Botón -->
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>
                    Buscar
                </button>
            </div>

        </div>

        @if($escuela || $buscar || request('fecha'))
            <div class="mt-3">
                <a href="{{ route('cliente.rutas') }}"
                   class="text-decoration-none small">
                    <i class="bi bi-x-circle me-1"></i>
                    Limpiar filtros
                </a>
            </div>
        @endif

    </form>
</div>

<!-- Resultados -->
<div class="d-flex justify-content-between align-items-center mb-3">

    <div>
        <h5 class="fw-bold mb-1">Rutas disponibles</h5>

        <p class="text-muted small mb-0">
            Horarios disponibles para la fecha seleccionada:
            <strong>{{ date('d/m/Y', strtotime($fecha)) }}</strong>
        </p>
    </div>

    <span class="badge bg-primary-subtle text-primary fs-6">
        {{ count($rutas) }} horarios
    </span>

</div>

@if(count($rutas) > 0)

    <div class="row g-4">

        @foreach($rutas as $ruta)

            <div class="col-lg-6">

                <div class="card route-card h-100 p-3">

                    <!-- Nombre de ruta -->
                    <div class="d-flex align-items-center gap-3 mb-3">

                        <div class="route-icon">
                            <i class="bi bi-bus-front-fill"></i>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">
                                {{ $ruta->ruta }}
                            </h5>

                            <span class="text-muted small">
                                {{ $ruta->escuela ?? 'Sin escuela asignada' }}
                            </span>
                        </div>

                    </div>

           


                    <!-- Origen y destino -->
                    <div class="route-detail mb-3">

                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-geo-alt-fill text-success me-2 mt-1"></i>

                            <div>
                                <small class="text-muted">Origen</small>

                                <div class="fw-semibold">
                                    {{ $ruta->punto_origen }}
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <i class="bi bi-geo-alt-fill text-danger me-2 mt-1"></i>

                            <div>
                                <small class="text-muted">Destino</small>

                                <div class="fw-semibold">
                                    {{ $ruta->punto_destino }}
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Información del horario -->
                    <div class="row g-3 mb-3">

                        <div class="col-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar3 me-1"></i>
                                Día
                            </small>

                            <div class="fw-semibold">
                                {{ $ruta->dia_semana }}
                            </div>
                        </div>

                        <div class="col-6">
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                Horario
                            </small>

                            <div class="fw-semibold">
                                {{ date('h:i A', strtotime($ruta->hora_salida)) }}
                                -
                                {{ date('h:i A', strtotime($ruta->hora_llegada)) }}
                            </div>
                        </div>


                        <div class="col-6">
                            <small class="text-muted">
                                <i class="bi bi-bus-front me-1"></i>
                                Bus
                            </small>

                            <div>
                                <button
                                    type="button"
                                    class="btn btn-link p-0 fw-semibold text-decoration-none"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalBus{{ $ruta->id_horario }}"
                                >
                                    {{ $ruta->placa }}
                                    <i class="bi bi-eye ms-1"></i>
                                </button>
                            </div>
                        </div>



                        <div class="col-6">
                            <small class="text-muted">
                                <i class="bi bi-person me-1"></i>
                                Conductor
                            </small>

                            <div>
                                <button
                                    type="button"
                                    class="btn btn-link p-0 fw-semibold text-decoration-none"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalConductor{{ $ruta->id_horario }}"
                                >
                                    {{ $ruta->conductor }}
                                    <i class="bi bi-eye ms-1"></i>
                                </button>
                            </div>
                        </div>


                    </div>

                    <!-- Disponibilidad -->
                    <div class="availability-box border-top mt-auto">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-people-fill text-primary me-2"></i>
                            Disponibilidad de asientos
                        </h6>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">
                                Capacidad del bus
                            </span>

                            <strong>
                                {{ $ruta->capacidad }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">
                                Asientos ocupados
                            </span>

                            <strong>
                                {{ $ruta->asientos_ocupados }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">
                                Asientos disponibles
                            </span>

                            @if($ruta->asientos_disponibles > 0)
                                <span class="badge bg-success fs-6">
                                    {{ $ruta->asientos_disponibles }}
                                </span>
                            @else
                                <span class="badge bg-danger fs-6">
                                    Completo
                                </span>
                            @endif
                        </div>

                        <!-- Barra de ocupación -->
                        <div class="progress mt-3" style="height: 8px;">

                            @php
                                $porcentaje = $ruta->capacidad > 0
                                    ? ($ruta->asientos_ocupados / $ruta->capacidad) * 100
                                    : 0;
                            @endphp

                            <div
                                class="progress-bar {{ $ruta->asientos_disponibles > 0 ? 'bg-primary' : 'bg-danger' }}"
                                role="progressbar"
                                style="width: {{ min($porcentaje, 100) }}%"
                            ></div>

                        </div>
                    @php
                        $serviciosRuta = collect($serviciosContratados)
                            ->where('id_ruta', $ruta->id_ruta);
                    @endphp

                    @if($ruta->asientos_disponibles > 0 && $serviciosRuta->isNotEmpty())

                        <button
                            type="button"
                            class="btn btn-primary w-100 mt-3"
                            data-bs-toggle="modal"
                            data-bs-target="#modalReserva{{ $ruta->id_horario }}"
                        >
                            <i class="bi bi-ticket-perforated me-1"></i>
                            Reservar asiento
                        </button>

                    @elseif($serviciosRuta->isEmpty())

                        <button class="btn btn-outline-secondary w-100 mt-3" disabled>
                            No tienes un servicio contratado para esta ruta
                        </button>

                    @else

                        <button class="btn btn-danger w-100 mt-3" disabled>
                            Ruta completa
                        </button>

                    @endif
                    </div>

                </div>

            </div>
            <!-- Modal para reservar asiento -->
@php
    $serviciosRuta = collect($serviciosContratados)
        ->where('id_ruta', $ruta->id_ruta);
@endphp

<div class="modal fade"
     id="modalReserva{{ $ruta->id_horario }}"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow">

            <form method="POST" action="{{ route('cliente.rutas.reservar') }}">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-ticket-perforated text-primary me-2"></i>
                        Reservar asiento
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <p class="text-secondary">
                        Ruta: <strong>{{ $ruta->ruta }}</strong><br>
                        Horario:
                        <strong>
                            {{ date('h:i A', strtotime($ruta->hora_salida)) }}
                            -
                            {{ date('h:i A', strtotime($ruta->hora_llegada)) }}
                        </strong>
                    </p>

                    <input type="hidden"
                           name="id_horario"
                           value="{{ $ruta->id_horario }}">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Estudiante y servicio contratado *
                        </label>

                        <select name="id_detalle"
                                class="form-select"
                                required>

                            <option value="">Seleccionar estudiante</option>

                            @foreach($serviciosRuta as $servicio)
                                <option value="{{ $servicio->id_detalle }}">
                                    {{ $servicio->estudiante }}
                                    ({{ date('d/m/Y', strtotime($servicio->fecha_inicio)) }}
                                    -
                                    {{ date('d/m/Y', strtotime($servicio->fecha_fin)) }})
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="alert alert-info mb-0 small">
                        <i class="bi bi-info-circle me-1"></i>
                        La reserva cubrirá el período del servicio contratado.
                        El sistema asignará automáticamente un asiento disponible.
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Confirmar reserva
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

            <!-- Modal del conductor -->
            <div class="modal fade"
                id="modalConductor{{ $ruta->id_horario }}"
                tabindex="-1"
                aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow">

                        <div class="modal-body text-center p-4">

                            @if($ruta->foto_conductor)
                                <img
                                    src="{{ asset('storage/' . $ruta->foto_conductor) }}"
                                    class="rounded-circle mb-3"
                                    style="width:130px;height:130px;object-fit:cover;"
                                    alt="Foto del conductor"
                                >
                            @else
                                <i class="bi bi-person-circle text-secondary"
                                style="font-size:100px;"></i>
                            @endif

                            <h5 class="fw-bold mb-1">
                                {{ $ruta->conductor }}
                            </h5>

                            <p class="text-muted mb-0">Conductor</p>

                        </div>

                    </div>
                </div>
            </div>


            <!-- Modal del bus -->
            <div class="modal fade"
                id="modalBus{{ $ruta->id_horario }}"
                tabindex="-1"
                aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow">

                        <div class="modal-body text-center p-4">

                            @if($ruta->foto_bus)
                                <img
                                    src="{{ asset('storage/' . $ruta->foto_bus) }}"
                                    class="rounded mb-3"
                                    style="width:100%;height:170px;object-fit:cover;"
                                    alt="Foto del bus"
                                >
                            @else
                                <i class="bi bi-bus-front text-secondary"
                                style="font-size:100px;"></i>
                            @endif

                            <h5 class="fw-bold mb-1">
                                {{ $ruta->placa }}
                            </h5>

                            <p class="text-muted mb-0">Bus asignado</p>

                        </div>

                    </div>
                </div>
            </div>
        @endforeach

    </div>

@else

    <!-- Sin resultados -->
    <div class="card border-0 shadow-sm text-center p-5">

        <i class="bi bi-map text-muted" style="font-size: 55px;"></i>

        <h5 class="fw-bold mt-3">
            No encontramos rutas
        </h5>

        <p class="text-muted mb-3">
            No hay horarios que coincidan con tu búsqueda.
            Prueba con otra fecha o cambia los filtros.
        </p>

        <a href="{{ route('cliente.rutas') }}"
           class="btn btn-outline-primary mx-auto">
            Ver todas las rutas
        </a>

    </div>

@endif
@endsection
