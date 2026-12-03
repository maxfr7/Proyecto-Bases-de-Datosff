
@extends('layouts.app')

@section('title', 'Contratos')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Contratos</h3>
        <p class="text-secondary mb-0">
            Administración de contratos de transporte escolar
        </p>
    </div>

    <a href="{{ route('contratos.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-lg"></i>
        Nuevo contrato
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

    <form action="{{ route('contratos.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-6">
            <input type="text"
                   name="buscar"
                   class="form-control"
                   placeholder="Buscar por cliente o número de contrato..."
                   value="{{ $buscar }}">
        </div>

        <div class="col-auto">
            <button class="btn btn-primary">
                <i class="bi bi-search"></i>
                Buscar
            </button>

            <a href="{{ route('contratos.index') }}"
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
                    <th>Cliente</th>
                    <th>Fecha inicio</th>
                    <th>Fecha fin</th>
                    <th>Estudiantes</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($contratos as $contrato)
                    <tr>
                        <td>{{ $contrato->id_contrato }}</td>

                        <td class="fw-semibold">
                            {{ $contrato->nombre_cliente }}
                        </td>

                        <td>{{ $contrato->fecha_inicio }}</td>

                        <td>{{ $contrato->fecha_fin }}</td>

                        <td>
                            {{ $contrato->cantidad_estudiantes }}
                        </td>

                        <td>
                            L. {{ number_format($contrato->total, 2) }}
                        </td>

                        <td>
                            @if($contrato->estado == 'activo')
                                <span class="badge bg-success">
                                    Activo
                                </span>
                            @elseif($contrato->estado == 'finalizado')
                                <span class="badge bg-secondary">
                                    Finalizado
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Cancelado
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('contratos.detalles', $contrato->id_contrato) }}"
                            class="btn btn-sm btn-outline-primary"
                            title="Ver detalles">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8"
                            class="text-center text-secondary py-4">
                            No hay contratos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="text-secondary">
        Total de contratos encontrados: {{ count($contratos) }}
    </div>

</div>

@endsection
