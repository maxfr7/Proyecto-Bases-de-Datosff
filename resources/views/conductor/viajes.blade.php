
@extends('layouts.conductor')

@section('titulo', 'Mis viajes')

@section('contenido')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Mis viajes</h3>
            <p class="text-secondary mb-0">
                Consulta los viajes que tienes asignados.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-bus-front text-primary me-2"></i>
                Historial de viajes
            </h5>

            <span class="badge bg-primary">
                {{ count($viajes) }} viajes
            </span>
        </div>

        @if(count($viajes) > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Ruta</th>
                            <th>Horario</th>
                            <th>Bus</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($viajes as $viaje)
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
                                    <span class="badge bg-light text-dark border">
                                        {{ $viaje->placa }}
                                    </span>
                                </td>

                                <td>
                                    @if($viaje->estado == 'programado')
                                        <span class="badge bg-primary">Programado</span>
                                    @elseif($viaje->estado == 'en_curso')
                                        <span class="badge bg-warning text-dark">En curso</span>
                                    @elseif($viaje->estado == 'finalizado')
                                        <span class="badge bg-success">Finalizado</span>
                                    @elseif($viaje->estado == 'cancelado')
                                        <span class="badge bg-danger">Cancelado</span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($viaje->estado) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('conductor.viajes.pasajeros', $viaje->id_viaje) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-people"></i> Ver pasajeros
                                    </a>
                             
                                        @if ($viaje->estado === 'programado')
                                            <form action="{{ route('conductor.viajes.cambiarEstado', $viaje->id_viaje) }}"
                                                method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm"
                                                        onclick="return confirm('¿Deseas iniciar este viaje?')">
                                                    <i class="bi bi-play-fill"></i>
                                                    Iniciar viaje
                                                </button>
                                            </form>

                                        @elseif ($viaje->estado === 'en_curso')
                                            <form action="{{ route('conductor.viajes.cambiarEstado', $viaje->id_viaje) }}"
                                                method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm"
                                                        onclick="return confirm('¿Deseas finalizar este viaje?')">
                                                    <i class="bi bi-check-circle"></i>
                                                    Finalizar viaje
                                                </button>
                                            </form>

                                        @else
                                            <span class="text-muted">Sin acciones</span>
                                        @endif
                                 
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <div class="text-center py-5">
                <i class="bi bi-calendar-x text-secondary" style="font-size: 3rem;"></i>

                <h5 class="fw-bold mt-3">No tienes viajes registrados</h5>

                <p class="text-secondary mb-0">
                    Cuando tengas viajes asignados aparecerán aquí.
                </p>
            </div>

        @endif

    </div>

@endsection
