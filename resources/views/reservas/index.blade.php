
@extends('layouts.app')

@section('title', 'Reservas')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Reservas</h3>
        <p class="text-secondary mb-0">
            Administración de reservas de transporte escolar
        </p>
    </div>

    <a href="{{ route('reservas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i>
        Nueva reserva
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card stat-card p-4">

    <form action="{{ route('reservas.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-6">
            <input type="text"
                   name="buscar"
                   class="form-control"
                   placeholder="Buscar estudiante, ruta, bus o reserva..."
                   value="{{ $buscar }}">
        </div>

        <div class="col-auto">
            <button class="btn btn-primary">
                <i class="bi bi-search"></i>
                Buscar
            </button>

            <a href="{{ route('reservas.index') }}"
               class="btn btn-outline-secondary">
                Limpiar
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Estudiante</th>
                    <th>Ruta</th>
                    <th>Bus</th>
                    <th>Horario</th>
                    <th>Asiento</th>
                    <th>Vigencia</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($reservas as $reserva)
                    <tr>
                        <td>{{ $reserva->id_reserva }}</td>

                        <td class="fw-semibold">
                            {{ $reserva->nombre_estudiante }}
                        </td>

                        <td>{{ $reserva->nombre_ruta }}</td>

                        <td>{{ $reserva->placa }}</td>

                        <td>
                            <span class="fw-semibold">
                                {{ $reserva->dia }}
                            </span>
                            <br>
                            <small class="text-secondary">
                                {{ substr($reserva->hora_salida, 0, 5) }}
                                -
                                {{ substr($reserva->hora_llegada, 0, 5) }}
                            </small>
                        </td>

                        <td>
                            {{ $reserva->numero_asiento }}
                        </td>

                        <td>
                            {{ $reserva->fecha_inicio }}
                            <br>
                            <small class="text-secondary">
                                hasta {{ $reserva->fecha_fin }}
                            </small>
                        </td>

                        <td>
                            @if($reserva->estado == 'activa')
                                <span class="badge bg-success">Activa</span>
                            @elseif($reserva->estado == 'finalizada')
                                <span class="badge bg-secondary">Finalizada</span>
                            @else
                                <span class="badge bg-danger">Cancelada</span>
                            @endif
                        </td>

                        <td>
                            @if($reserva->estado == 'activa')

                                <a href="{{ route('reservas.edit', $reserva->id_reserva) }}"
                                class="btn btn-sm btn-outline-primary"
                                title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('reservas.finalizar', $reserva->id_reserva) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('¿Deseas finalizar esta reserva?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-success"
                                            title="Finalizar">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>

                                <form action="{{ route('reservas.cancelar', $reserva->id_reserva) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('¿Seguro que deseas cancelar esta reserva?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Cancelar reserva">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>

                            @else
                                <span class="text-secondary small">Sin acciones</span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="9"
                            class="text-center text-secondary py-4">
                            No hay reservas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="text-secondary">
        Total de reservas encontradas: {{ count($reservas) }}
    </div>

</div>

@endsection
