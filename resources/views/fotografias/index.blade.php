
@extends('layouts.app')

@section('title', 'Fotografías')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Fotografías</h3>
        <p class="text-secondary mb-0">Administración de fotografías de buses y trabajadores.</p>
    </div>

    <a href="{{ route('fotografias.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Registrar fotografía
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<div class="card stat-card p-4">

    <form action="{{ route('fotografias.index') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-10">
            <input type="text" name="buscar" class="form-control"
                placeholder="Buscar por descripción, placa o nombre..."
                value="{{ $buscar }}">
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search"></i>
            </button>

            <a href="{{ route('fotografias.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>Fotografía</th>
                    <th>Descripción</th>
                    <th>Tipo</th>
                    <th>Propietario</th>
                    <th>Principal</th>
                    <th>Estado</th>
                    <th>Fecha de subida</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($fotografias as $foto)
                    <tr>
                        <td>
                        <a href="{{ route('fotografias.ver', $foto->id_foto) }}"
                        target="_blank">
                            <img src="{{ asset('storage/' . $foto->ruta_archivo) }}"
                                alt="Fotografía"
                                width="75"
                                height="60"
                                style="object-fit: cover; border-radius: 8px;">
                        </a>
                        </td>

                        <td>{{ $foto->descripcion ?? 'Sin descripción' }}</td>

                        <td>{{ $foto->tipo_propietario }}</td>

                        <td class="fw-semibold">
                            {{ $foto->propietario ?? 'No disponible' }}
                        </td>

                        <td>
                            @if($foto->es_principal)
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-star-fill"></i> Principal
                                </span>
                            @else
                                <span class="badge bg-secondary">Secundaria</span>
                            @endif
                        </td>

                        <td>
                            @if($foto->activa)
                                <span class="badge bg-success">Activa</span>
                            @else
                                <span class="badge bg-danger">Inactiva</span>
                            @endif
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($foto->subida_en)->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            <div class="d-flex gap-2 flex-wrap">

                                {{-- Marcar como principal --}}
                                @if(!$foto->es_principal && $foto->activa)
                                    <form action="{{ route('fotografias.principal', $foto->id_foto) }}"
                                        method="POST">
                                        @csrf
                                        @method('PUT')

                                        <button class="btn btn-sm btn-outline-warning"
                                                title="Marcar como principal">
                                            <i class="bi bi-star"></i>
                                        </button>
                                    </form>
                                @endif

                                {{-- Activar / Desactivar --}}
                                <form action="{{ route('fotografias.estado', $foto->id_foto) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')

                                    <button class="btn btn-sm {{ $foto->activa ? 'btn-outline-secondary' : 'btn-outline-success' }}"
                                            title="{{ $foto->activa ? 'Desactivar' : 'Activar' }}">
                                        <i class="bi {{ $foto->activa ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                    </button>
                                </form>

                                {{-- Eliminar --}}
                                <form action="{{ route('fotografias.destroy', $foto->id_foto) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Seguro que deseas eliminar esta fotografía permanentemente?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger"
                                            title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">
                            No hay fotografías registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="text-secondary">
        Total de fotografías: {{ count($fotografias) }}
    </div>

</div>

@endsection
