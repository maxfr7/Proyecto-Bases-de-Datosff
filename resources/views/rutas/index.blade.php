
@extends('layouts.app')

@section('title', 'Rutas y servicios')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Rutas y servicios</h3>
        <p class="text-secondary mb-0">
            Administración de rutas, horarios y escuelas
        </p>
    </div>

</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- NAVEGACIÓN ENTRE APARTADOS --}}
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="#apartado-rutas" class="btn btn-outline-primary">
        <i class="bi bi-signpost-2"></i> Rutas
    </a>

    <a href="#apartado-horarios" class="btn btn-outline-primary">
        <i class="bi bi-calendar-week"></i> Horarios
    </a>

    <a href="#apartado-escuelas" class="btn btn-outline-primary">
        <i class="bi bi-building"></i> Escuelas
    </a>
    <a href="#apartado-tarifas" class="btn btn-outline-primary">
        <i class="bi bi-cash-coin"></i> Tarifas
    </a>
    <a href="#apartado-viajes" class="btn btn-outline-primary">
    <i class="bi bi-bus-front"></i> Viajes
    </a>
</div>

{{-- BUSCADOR GENERAL --}}
<div class="card stat-card p-3 mb-4">
    <form action="{{ route('rutas.index') }}" method="GET"
          class="row g-2">

        <div class="col-md-6">
            <input
                type="text"
                name="buscar"
                class="form-control"
                placeholder="Buscar rutas, horarios o escuelas..."
                value="{{ $buscar }}"
            >
        </div>

        <div class="col-auto">
            <button class="btn btn-primary">
                <i class="bi bi-search"></i> Buscar
            </button>
        </div>

        <div class="col-auto">
            <a href="{{ route('rutas.index') }}"
               class="btn btn-outline-secondary">
                Limpiar
            </a>
        </div>
    </form>
</div>

{{-- ========================================= --}}
{{-- APARTADO DE RUTAS --}}
{{-- ========================================= --}}
<div class="card stat-card p-4 mb-4" id="apartado-rutas">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-signpost-2 me-2"></i>Rutas
            </h4>
            <small class="text-secondary">
                Rutas de transporte registradas
            </small>
        </div>

        <a href="{{ route('rutas.create') }}"
           class="btn btn-outline-primary">
            <i class="bi bi-plus-lg"></i> Nueva ruta
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Origen</th>
                    <th>Destino</th>
                    <th>Tipo de servicio</th>
                    <th>Escuela</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($rutas as $ruta)
                    <tr>
                        <td>{{ $ruta->id_ruta }}</td>
                        <td class="fw-semibold">{{ $ruta->nombre }}</td>
                        <td>{{ $ruta->punto_origen }}</td>
                        <td>{{ $ruta->punto_destino }}</td>
                        <td>{{ $ruta->nombre_tipo_servicio }}</td>
                        <td>{{ $ruta->nombre_escuela ?? 'Sin escuela asignada' }}</td>

                        <td>
                            <a href="{{ route('rutas.edit', $ruta->id_ruta) }}"
                               class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                action="{{ route('rutas.destroy', $ruta->id_ruta) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('¿Seguro que deseas eliminar esta ruta?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">
                            No se encontraron rutas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="text-secondary">
        Total de rutas: {{ count($rutas) }}
    </div>
</div>

{{-- ========================================= --}}
{{-- APARTADO DE HORARIOS --}}
{{-- ========================================= --}}
<div class="card stat-card p-4 mb-4" id="apartado-horarios">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-calendar-week me-2"></i>Horarios
            </h4>
            <small class="text-secondary">
                Horarios asignados a rutas, buses y trabajadores
            </small>

        </div>
         <a href="{{ route('horarios.create') }}" class="btn btn-outline-primary">
                <i class="bi bi-plus-lg"></i> Nuevo horario
            </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Ruta</th>
                    <th>Bus</th>
                    <th>Conductor</th>
                    <th>Niñera</th>
                    <th>Día</th>
                    <th>Salida</th>
                    <th>Llegada</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($horarios as $horario)
                    <tr>
                        <td>{{ $horario->id_horario }}</td>
                        <td class="fw-semibold">{{ $horario->nombre_ruta }}</td>
                        <td>{{ $horario->placa }}</td>
                        <td>{{ $horario->nombre_conductor }}</td>
                        <td>{{ $horario->nombre_ninera }}</td>
                        <td>{{ $horario->dia }}</td>
                        <td>{{ substr($horario->hora_salida, 0, 5) }}</td>
                        <td>{{ substr($horario->hora_llegada, 0, 5) }}</td>

                        <td>
                            @if($horario->activo)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('horarios.edit', $horario->id_horario) }}"
                            class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('horarios.destroy', $horario->id_horario) }}"
                                method="POST" class="d-inline"
                                onsubmit="return confirm('¿Eliminar este horario?')">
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
                        <td colspan="10" class="text-center text-secondary py-4">
                            No hay horarios registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="text-secondary">
        Total de horarios: {{ count($horarios) }}
    </div>
</div>

{{-- ========================================= --}}
{{-- APARTADO DE ESCUELAS --}}
{{-- ========================================= --}}
<div class="card stat-card p-4 mb-4" id="apartado-escuelas">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-building me-2"></i>Escuelas
            </h4>
            <small class="text-secondary">
                Centros educativos asociados al transporte
            </small>

        </div>
          <a href="{{ route('escuelas.create') }}" class="btn btn-outline-primary">
                <i class="bi bi-plus-lg"></i> Nueva escuela
            </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre de la escuela</th>
                    <th>Dirección</th>
                    <th>Calendario educativo</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($escuelas as $escuela)
                    <tr>
                        <td>{{ $escuela->id_escuela }}</td>
                        <td class="fw-semibold">{{ $escuela->nombre }}</td>
                        <td>{{ $escuela->direccion ?? 'No registrada' }}</td>
                        <td>{{ $escuela->calendario }}</td>
                        <td>
                            <a href="{{ route('escuelas.edit', $escuela->id_escuela) }}"
                            class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('escuelas.destroy', $escuela->id_escuela) }}"
                                method="POST" class="d-inline"
                                onsubmit="return confirm('¿Eliminar esta escuela?')">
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
                        <td colspan="5" class="text-center text-secondary py-4">
                            No hay escuelas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="text-secondary">
        Total de escuelas: {{ count($escuelas) }}
    </div>
</div>

{{-- ========================================= --}}
{{-- APARTADO DE TARIFAS --}}
{{-- ========================================= --}}
<div class="card stat-card p-4 mb-4" id="apartado-tarifas">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-cash-coin me-2"></i>Tarifas
            </h4>

            <small class="text-secondary">
                Administración de precios y modalidades de servicio
            </small>
        </div>

        <a href="{{ route('tarifas.create') }}" class="btn btn-outline-primary">
            <i class="bi bi-plus-lg"></i> Nueva tarifa
        </a>
    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Ruta</th>
                    <th>Modalidad</th>
                    <th>Precio</th>
                    <th>Vigente desde</th>
                    <th>Vigente hasta</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($tarifas as $tarifa)

                    <tr>
                        <td>{{ $tarifa->id_tarifa }}</td>

                        <td class="fw-semibold">
                            {{ $tarifa->ruta }}
                            <br>
                            <small class="text-secondary fw-normal">
                                {{ $tarifa->punto_origen }}
                                →
                                {{ $tarifa->punto_destino }}
                            </small>
                        </td>

                        <td>{{ $tarifa->modalidad }}</td>

                        <td class="fw-semibold">
                            L. {{ number_format($tarifa->precio, 2) }}
                        </td>

                        <td>{{ $tarifa->vigente_desde }}</td>

                        <td>
                            {{ $tarifa->vigente_hasta ?? 'Indefinida' }}
                        </td>

                        <td>
                            <a href="{{ route('tarifas.edit', $tarifa->id_tarifa) }}"
                               class="btn btn-sm btn-outline-warning"
                               title="Editar tarifa">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                action="{{ route('tarifas.destroy', $tarifa->id_tarifa) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('¿Seguro que deseas eliminar esta tarifa?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Eliminar tarifa">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">
                            No hay tarifas registradas.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="text-secondary">
        Total de tarifas: {{ count($tarifas) }}
    </div>

</div>


{{-- ========================================= --}}
{{-- APARTADO DE VIAJES --}}
{{-- ========================================= --}}

<div class="card stat-card p-4 mb-4" id="apartado-viajes">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-bus-front me-2"></i>Viajes
            </h4>

            <small class="text-secondary">
                Registro y seguimiento de viajes programados
            </small>
        </div>

        <a href="{{ route('viajes.create') }}"
           class="btn btn-outline-primary">
            <i class="bi bi-plus-lg"></i> Nuevo viaje
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Ruta</th>
                    <th>Bus</th>
                    <th>Conductor</th>
                    <th>Niñera</th>
                    <th>Horario</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($viajes as $viaje)

                    <tr>
                        <td>{{ $viaje->id_viaje }}</td>

                        <td class="fw-semibold">
                            {{ $viaje->fecha }}
                            <br>
                            <small class="text-secondary">
                                {{ ucfirst($viaje->dia) }}
                            </small>
                        </td>

                        <td>
                            <span class="fw-semibold">
                                {{ $viaje->nombre_ruta }}
                            </span>
                            <br>
                            <small class="text-secondary">
                                {{ $viaje->punto_origen }}
                                →
                                {{ $viaje->punto_destino }}
                            </small>
                        </td>

                        <td>{{ $viaje->placa }}</td>

                        <td>{{ $viaje->nombre_conductor }}</td>

                        <td>{{ $viaje->nombre_ninera }}</td>

                        <td>
                            {{ substr($viaje->hora_salida, 0, 5) }}
                            -
                            {{ substr($viaje->hora_llegada, 0, 5) }}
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
                                    {{ $viaje->estado }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('viajes.edit', $viaje->id_viaje) }}"
                            class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="{{ route('viajes.pasajeros', $viaje->id_viaje) }}"
                                class="btn btn-sm btn-outline-primary"
                                title="Ver pasajeros">
                                    <i class="bi bi-people"></i> Pasajeros
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center text-secondary py-4">
                            No hay viajes registrados.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="text-secondary">
        Total de viajes: {{ count($viajes) }}
    </div>

</div>


@endsection
