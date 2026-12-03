
@extends('layouts.app')

@section('title', 'Clientes')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Clientes</h3>
        <p class="text-secondary mb-0">
            Administración de padres y responsables registrados
        </p>
    </div>

    <a href="{{ route('clientes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i>
        Nuevo cliente
    </a>
</div>

{{-- Mensajes --}}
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

{{-- Contenedor principal --}}
<div class="card stat-card p-4">

    {{-- Buscador --}}
    <form action="{{ route('clientes.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-6">
            <input
                type="text"
                name="buscar"
                class="form-control"
                placeholder="Buscar por nombre, teléfono o correo..."
                value="{{ $buscar }}"
            >
        </div>

        <div class="col-auto">
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-search"></i>
                Buscar
            </button>
        </div>

        <div class="col-auto">
            <a href="{{ route('clientes.index') }}"
               class="btn btn-outline-secondary">
                Limpiar
            </a>
        </div>

    </form>

    {{-- Tabla --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre completo</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Dirección</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($clientes as $cliente)

                    <tr>

                        <td>{{ $cliente->id_cliente }}</td>

                        <td class="fw-semibold">
                            {{ $cliente->nombre_completo }}
                        </td>

                        <td>
                            {{ $cliente->telefono ?? 'No registrado' }}
                        </td>

                        <td>
                            {{ $cliente->correo ?? 'No registrado' }}
                        </td>

                        <td>
                            {{ $cliente->direccion ?? 'No registrada' }}
                        </td>

                        <td>

                            <a href="{{ route('clientes.edit', $cliente->id_cliente) }}"
                               class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                action="{{ route('clientes.destroy', $cliente->id_cliente) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('¿Seguro que deseas eliminar este cliente?')">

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
                        <td colspan="6"
                            class="text-center text-secondary py-4">
                            No se encontraron clientes.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="text-secondary">
        Total encontrados: {{ count($clientes) }}
    </div>

</div>

@endsection
