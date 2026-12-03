
@extends('layouts.conductor')

@section('titulo', 'Inicio')

@section('contenido')

<div class="container-fluid">

    {{-- BIENVENIDA --}}
    <div class="p-4 p-md-5 rounded-4 mb-4 text-white"
         style="background: linear-gradient(120deg, #172554, #2563eb);">

        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-light text-primary mb-3">
                    Panel del conductor
                </span>

                <h2 class="fw-bold mb-2">
                    ¡Hola, {{ session('usuario')['nombre_usuario'] }}!
                </h2>

                <p class="mb-0 opacity-75">
                    Bienvenido a RutaFácil. Aquí puedes consultar tus viajes,
                    horarios y estudiantes asignados.
                </p>
            </div>

            <div class="col-md-4 text-md-end mt-4 mt-md-0">
                <i class="bi bi-bus-front-fill"
                   style="font-size: 90px; opacity: .85;"></i>
            </div>
        </div>
    </div>

    {{-- TARJETAS DE RESUMEN --}}
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Viajes programados</p>
                        <h2 class="fw-bold mb-0">
                            {{ $viajesProgramados ?? 0 }}
                        </h2>
                    </div>
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10">
                        <i class="bi bi-calendar-check text-primary fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Viajes finalizados</p>
                        <h2 class="fw-bold mb-0">
                            {{ $viajesFinalizados ?? 0 }}
                        </h2>
                    </div>
                    <div class="rounded-3 p-3 bg-success bg-opacity-10">
                        <i class="bi bi-check-circle text-success fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Próximos viajes</p>
                        <h2 class="fw-bold mb-0">
                            {{ $proximosViajes ?? 0 }}
                        </h2>
                    </div>
                    <div class="rounded-3 p-3 bg-warning bg-opacity-10">
                        <i class="bi bi-clock-history text-warning fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

{{-- PRÓXIMOS VIAJES --}}
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Próximos viajes</h5>
            <p class="text-secondary mb-0">
                Tus siguientes recorridos asignados.
            </p>
        </div>

        <a href="{{ route('conductor.viajes') }}"
           class="btn btn-outline-primary btn-sm">
            Ver todos
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle table-hover">

            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Ruta</th>
                    <th>Horario</th>
                    <th>Bus</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
                @forelse($listaProximosViajes as $viaje)

                    <tr>
                        <td>
                            {{ date('d/m/Y', strtotime($viaje->fecha)) }}
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $viaje->ruta }}
                            </div>
                            <small class="text-secondary">
                                {{ $viaje->punto_origen }}
                                →
                                {{ $viaje->punto_destino }}
                            </small>
                        </td>

                        <td>
                            {{ date('h:i A', strtotime($viaje->hora_salida)) }}
                            -
                            {{ date('h:i A', strtotime($viaje->hora_llegada)) }}
                        </td>

                        <td>
                            <span class="badge bg-light text-dark">
                                {{ $viaje->placa }}
                            </span>
                        </td>

                        <td>
                            @if($viaje->estado == 'programado')
                                <span class="badge bg-primary">Programado</span>
                            @elseif($viaje->estado == 'en_curso')
                                <span class="badge bg-warning text-dark">En curso</span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">
                            <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>
                            No tienes próximos viajes asignados.
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

</div>

    {{-- ACCESOS RÁPIDOS --}}
    <h5 class="fw-bold mb-3">Accesos rápidos</h5>

    <div class="row g-4">

        <div class="col-md-4">
            <a href="{{ route('conductor.viajes') }}"
               class="text-decoration-none text-dark">

                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="mb-3">
                        <i class="bi bi-bus-front-fill fs-1 text-primary"></i>
                    </div>

                    <h5 class="fw-bold">Mis viajes</h5>

                    <p class="text-secondary mb-3">
                        Consulta tus viajes asignados y revisa sus detalles.
                    </p>

                    <span class="text-primary fw-semibold">
                        Ver mis viajes <i class="bi bi-arrow-right"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('conductor.horarios') }}"
               class="text-decoration-none text-dark">

                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="mb-3">
                        <i class="bi bi-calendar-week fs-1 text-success"></i>
                    </div>

                    <h5 class="fw-bold">Mis horarios</h5>

                    <p class="text-secondary mb-3">
                        Revisa los días y horarios de tus rutas.
                    </p>

                    <span class="text-success fw-semibold">
                        Ver horarios <i class="bi bi-arrow-right"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('conductor.viajes') }}"
               class="text-decoration-none text-dark">

                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="mb-3">
                        <i class="bi bi-people-fill fs-1 text-warning"></i>
                    </div>

                    <h5 class="fw-bold">Pasajeros</h5>

                    <p class="text-secondary mb-3">
                        Consulta los estudiantes de cada viaje asignado.
                    </p>

                    <span class="text-warning fw-semibold">
                        Consultar pasajeros <i class="bi bi-arrow-right"></i>
                    </span>
                </div>
            </a>
        </div>

    </div>

    {{-- MENSAJE INFORMATIVO --}}
    <div class="alert alert-primary border-0 rounded-4 mt-4 p-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-info-circle-fill fs-3 me-3"></i>
            <div>
                <h6 class="fw-bold mb-1">Recuerda</h6>
                <p class="mb-0">
                    Mantén actualizada la información de tus viajes
                    y registra correctamente la subida y bajada
                    de los estudiantes.
                </p>
            </div>
        </div>
    </div>

</div>

@endsection
