
@extends('layouts.cliente')

@section('titulo', 'Mis reservas')

@section('contenido')

<div class="mb-4">
    <h2 class="fw-bold mb-1">Mis reservas</h2>
    <p class="text-muted mb-0">
        Consulta las reservas de tus estudiantes.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        @if(count($reservas) > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Estudiante</th>
                            <th>Ruta</th>
                            <th>Horario</th>
                            <th>Asiento</th>
                            <th>Vigencia</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($reservas as $reserva)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $reserva->estudiante }}
                                </td>

                                <td>
                                    {{ $reserva->ruta }}
                                </td>

                                <td>
                                    <div>
                                        {{ ucfirst($reserva->dia_semana) }}
                                    </div>

                                    <small class="text-muted">
                                        {{ date('h:i A', strtotime($reserva->hora_salida)) }}
                                        -
                                        {{ date('h:i A', strtotime($reserva->hora_llegada)) }}
                                    </small>
                                </td>

                                <td>
                                    {{ $reserva->numero_asiento }}
                                </td>

                                <td>
                                    <small>
                                        {{ date('d/m/Y', strtotime($reserva->fecha_inicio)) }}
                                        <br>
                                        hasta
                                        {{ date('d/m/Y', strtotime($reserva->fecha_fin)) }}
                                    </small>
                                </td>

                                <td>
                                    @if($reserva->estado == 'activa')
                                        <span class="badge bg-success">
                                            Activa
                                        </span>
                                    @elseif($reserva->estado == 'finalizada')
                                        <span class="badge bg-secondary">
                                            Finalizada
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            {{ ucfirst($reserva->estado) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <div class="text-center py-5">
                <i class="bi bi-calendar-x fs-1 text-muted"></i>

                <h5 class="fw-bold mt-3">
                    No tienes reservas registradas
                </h5>

                <p class="text-muted mb-0">
                    Cuando tengas reservas asociadas a tus estudiantes,
                    aparecerán aquí.
                </p>
            </div>

        @endif

    </div>
</div>

@endsection
