
@extends('layouts.app')

@section('title', 'Documentos')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Documentos</h3>
        <p class="text-secondary mb-0">
            Administración de documentos del personal
        </p>
    </div>

    <a href="{{ route('documentos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Registrar documento
    </a>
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

<div class="card stat-card p-4">

    <form action="{{ route('documentos.index') }}" method="GET"
          class="row g-2 mb-4">

        <div class="col-md-9">
            <input type="text"
                   name="buscar"
                   class="form-control"
                   placeholder="Buscar documento, estado o trabajador..."
                   value="{{ $buscar }}">
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">
                <i class="bi bi-search"></i> Buscar
            </button>

            <a href="{{ route('documentos.index') }}"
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
                    <th>Documento</th>
                    <th>Personal</th>
                    <th>Tipo</th>
                    <th>Emisión</th>
                    <th>Vencimiento</th>
                    <th>Estado</th>
                    <th>Archivo</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($documentos as $documento)

                    <tr>
                        <td>{{ $documento->id_documento }}</td>

                        <td class="fw-semibold">
                            {{ $documento->tipo_documento }}
                        </td>

                        <td>{{ $documento->propietario }}</td>

                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $documento->tipo_personal }}
                            </span>
                        </td>

                        <td>
                            {{ $documento->fecha_emision ?? 'No indicada' }}
                        </td>

                        <td>
                            @if($documento->fecha_vencimiento)
                                {{ $documento->fecha_vencimiento }}
                            @else
                                Sin vencimiento
                            @endif
                        </td>

                        <td>
                            @if($documento->estado === 'pendiente')
                                <span class="badge bg-warning text-dark">
                                    Pendiente
                                </span>
                            @elseif($documento->estado === 'aprobado')
                                <span class="badge bg-success">
                                    Aprobado
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Rechazado
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($documento->ruta_archivo)
                                <a href="{{ asset('storage/' . $documento->ruta_archivo) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-earmark-text"></i>
                                    Ver
                                </a>
                            @else
                                <span class="text-secondary">Sin archivo</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                @if($documento->estado === 'pendiente')

                                    <form action="{{ route('documentos.aprobar', $documento->id_documento) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Aprobar este documento?')">
                                        @csrf
                                        @method('PUT')

                                        <button class="btn btn-sm btn-outline-success"
                                                title="Aprobar">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('documentos.rechazar', $documento->id_documento) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Rechazar este documento?')">
                                        @csrf
                                        @method('PUT')

                                        <button class="btn btn-sm btn-outline-danger"
                                                title="Rechazar">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>

                                @endif

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center text-secondary py-4">
                            No se encontraron documentos registrados.
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

    <div class="text-secondary">
        Total de documentos: {{ count($documentos) }}
    </div>

</div>

@endsection
