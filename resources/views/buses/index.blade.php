
@extends('layouts.app')

@section('title', 'Buses')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Buses</h3>
        <p class="text-secondary mb-0">
            Administración de buses registrados
        </p>
    </div>

    <a href="{{ route('buses.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i>
        Nuevo bus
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

<div class="card stat-card p-4">

    <form action="{{ route('buses.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-6">
            <input
                type="text"
                name="buscar"
                class="form-control"
                placeholder="Buscar por placa, marca o modelo..."
                value="{{ $buscar }}"
            >
        </div>

        <div class="col-auto">
            <button class="btn btn-primary">
                <i class="bi bi-search"></i>
                Buscar
            </button>
        </div>

        <div class="col-auto">
            <a href="{{ route('buses.index') }}"
               class="btn btn-outline-secondary">
                Limpiar
            </a>
        </div>

    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Placa</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Asientos</th>
                    <th>Estado</th>
                    <th>GPS</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($buses as $bus)

                    <tr>
                        <td>{{ $bus->id_bus }}</td>

                        <td class="fw-semibold">
                            {{ $bus->placa }}
                        </td>

                        <td>{{ $bus->nombre_marca }}</td>

                        <td>{{ $bus->nombre_modelo }}</td>

                        <td>{{ $bus->anio ?? 'No registrado' }}</td>

                        <td>{{ $bus->numero_asientos }}</td>

                        <td>
                            @if(strtolower($bus->nombre_estado) === 'activo')
                                <span class="badge bg-success">
                                    {{ $bus->nombre_estado }}
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    {{ $bus->nombre_estado }}
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($bus->id_dispositivo)
                                <span class="badge bg-success">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    Asignado
                                </span>

                                <div class="small text-muted mt-1">
                                    {{ $bus->codigo_dispositivo }}
                                </div>

                                <button type="button"
                                        class="btn btn-sm btn-outline-primary mt-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalGps{{ $bus->id_bus }}">
                                    <i class="bi bi-pencil"></i>
                                    Administrar
                                </button>
                            @else
                                <span class="badge bg-secondary">
                                    Sin GPS
                                </span>

                                <button type="button"
                                        class="btn btn-sm btn-outline-success mt-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalGps{{ $bus->id_bus }}">
                                    <i class="bi bi-plus-lg"></i>
                                    Agregar GPS
                                </button>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary"
                                    disabled>
                                <i class="bi bi-eye"></i>
                            </button>

                            <a href="{{ route('buses.edit', $bus->id_bus) }}"
                                class="btn btn-sm btn-outline-warning"
                                title="Editar bus">
                                    <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                action="{{ route('buses.destroy', $bus->id_bus) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('¿Seguro que deseas eliminar este bus?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="9"
                            class="text-center text-secondary py-4">
                            No se encontraron buses registrados.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="text-secondary">
        Total encontrados: {{ count($buses) }}
    </div>

</div>
@foreach($buses as $bus)
    <div class="modal fade"
        id="modalGps{{ $bus->id_bus }}"
        tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <form method="POST"
                      action="{{ route('buses.gps.store', $bus->id_bus) }}">

                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-geo-alt-fill text-primary"></i>
                            Dispositivo GPS
                        </h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <p class="text-muted">
                            Bus: <strong>{{ $bus->placa }}</strong>
                        </p>

                        <label class="form-label">
                            Código del dispositivo
                        </label>

                        <input type="text"
                               name="codigo_dispositivo"
                               class="form-control"
                               maxlength="40"
                               placeholder="Ej. GPS-001"
                               required>

                        <small class="text-muted">
                            Si ya existe un GPS activo, se reemplazará
                            conservando el historial del anterior.
                        </small>

                    </div>

                    <div class="modal-footer">
                        <button type="button"
                                class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Guardar dispositivo
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endforeach

@endsection
