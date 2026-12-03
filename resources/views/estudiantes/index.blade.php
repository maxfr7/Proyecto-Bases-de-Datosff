
@extends('layouts.app')

@section('title', 'Estudiantes')

@section('content')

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

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Estudiantes</h3>
        <p class="text-secondary mb-0">
            Administración de estudiantes registrados
        </p>
    </div>

    <a href="{{ route('estudiantes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i>
        Nuevo estudiante
    </a>
</div>

<div class="card stat-card p-4">

    <form action="{{ route('estudiantes.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-6">
            <input
                type="text"
                name="buscar"
                class="form-control"
                placeholder="Buscar por nombre o apellido..."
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
            <a href="{{ route('estudiantes.index') }}"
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
                    <th>Estudiante</th>
                    <th>Cliente responsable</th>
                    <th>Escuela</th>
                    <th>Grado</th>
                    <th>Fecha nacimiento</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($estudiantes as $estudiante)

                    <tr>

                        <td>{{ $estudiante->id_estudiante }}</td>

                        <td class="fw-semibold">
                            {{ $estudiante->nombre_estudiante }}
                        </td>

                        <td>
                            {{ $estudiante->nombre_cliente }}
                        </td>

                        <td>
                            {{ $estudiante->nombre_escuela }}
                        </td>

                        <td>
                            {{ $estudiante->nombre_grado ?? 'Sin asignar' }}
                        </td>

                        <td>
                            {{ $estudiante->fecha_nacimiento ?? 'No registrada' }}
                        </td>

                        <td>
                            @if($estudiante->activo)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </td>

                        <td class="text-nowrap">

                            <a href="{{ route('estudiantes.show', $estudiante->id_estudiante) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Ver ficha">
                                <i class="bi bi-eye"></i>
                            </a>

                            @if($estudiante->activo)

                                <a href="{{ route('estudiantes.edit', $estudiante->id_estudiante) }}"
                                class="btn btn-sm btn-outline-warning"
                                title="Editar estudiante">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('estudiantes.destroy', $estudiante->id_estudiante) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('¿Deseas desactivar este estudiante?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            @else

                                <form action="{{ route('estudiantes.activar', $estudiante->id_estudiante) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('¿Deseas volver a activar este estudiante?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-sm btn-outline-success"
                                            title="Activar estudiante">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8"
                            class="text-center text-secondary py-4">
                            No se encontraron estudiantes.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="text-secondary">
        Total encontrados: {{ count($estudiantes) }}
    </div>

</div>

@endsection
