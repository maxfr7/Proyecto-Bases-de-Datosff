
@extends('layouts.app')

@section('title', 'Control de usuarios')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Control de usuarios</h3>
        <p class="text-secondary mb-0">
            Administra las cuentas de clientes y conductores.
        </p>
    </div>

    <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus"></i> Crear cuenta
    </a>
</div>

{{-- Mensajes --}}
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

{{-- Total de usuarios --}}
<div class="card stat-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <p class="text-secondary mb-1">Total de cuentas</p>
            <h3 class="fw-bold mb-0">{{ count($usuarios) }}</h3>
        </div>

        <i class="bi bi-people fs-1 text-primary"></i>
    </div>
</div>

{{-- Buscador --}}
<form action="{{ route('usuarios.index') }}" method="GET" class="row g-2 mb-4">

    <div class="col-md-5">
        <input
            type="text"
            name="buscar"
            class="form-control"
            placeholder="Buscar por persona, usuario o rol..."
            value="{{ $buscar }}"
        >
    </div>

    <div class="col-auto">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search"></i> Buscar
        </button>
    </div>

    <div class="col-auto">
        <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">
            Limpiar
        </a>
    </div>

</form>

{{-- Tabla --}}
<div class="card stat-card p-4">

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Persona</th>
                    <th>Nombre de usuario</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($usuarios as $usuario)

                    <tr>
                        <td>{{ $usuario->id_usuario }}</td>

                        <td class="fw-semibold">
                            {{ $usuario->nombre }}
                        </td>

                        <td>
                            {{ $usuario->nombre_usuario }}
                        </td>

                        <td>
                            @if($usuario->rol === 'cliente')
                                <span class="badge bg-info text-dark">
                                    Cliente
                                </span>
                            @else
                                <span class="badge bg-primary">
                                    Conductor
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($usuario->activo)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </td>

                        <td class="text-center">

                            <form
                                action="{{ route('usuarios.estado', $usuario->id_usuario) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('¿Deseas cambiar el estado de esta cuenta?')"
                            >
                                @csrf
                                @method('PUT')

                                @if($usuario->activo)
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-person-x"></i> Desactivar
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-person-check"></i> Activar
                                    </button>
                                @endif

                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            No se encontraron cuentas de usuario.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="text-secondary">
        Mostrando {{ count($usuarios) }} cuenta(s).
    </div>

</div>

@endsection
