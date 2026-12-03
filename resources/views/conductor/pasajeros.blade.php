
@extends('layouts.conductor')

@section('titulo', 'Pasajeros')

@section('contenido')

    <div class="mb-4">
        <a href="{{ route('conductor.viajes') }}"
           class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Volver a mis viajes
        </a>

        <h3 class="fw-bold mt-3">Pasajeros del viaje</h3>
        <p class="text-secondary mb-0">
            Consulta los estudiantes y su asistencia.
        </p>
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

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- REGISTRO RFID -->
    <div class="card stat-card p-4 mb-4">
        <h5 class="fw-bold mb-2">
            <i class="bi bi-credit-card-2-front me-2"></i>
            Registrar asistencia RFID
        </h5>

        <p class="text-secondary">
            Escanea la tarjeta del estudiante para registrar su subida o bajada.
        </p>

        <form
            action="{{ route('conductor.viajes.registrarLectura', $viaje->id_viaje) }}"
            method="POST"
        >
            @csrf

            <div class="row g-3 align-items-end">

                <div class="col-md-5">
                    <label class="form-label fw-semibold">
                        Código UID de la tarjeta
                    </label>

                    <input
                        type="text"
                        name="codigo_uid"
                        class="form-control"
                        placeholder="Escanea o escribe el código UID"
                        value="{{ old('codigo_uid') }}"
                        required
                        autofocus
                        autocomplete="off"
                    >
                    @error('codigo_uid')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Tipo de lectura
                    </label>

                    <select name="id_tipo_lectura" class="form-select" required>
                        <option value="">Seleccionar...</option>
                        <option value="1" {{ old('id_tipo_lectura') == '1' ? 'selected' : '' }}>
                            Subida al bus
                        </option>
                        <option value="2" {{ old('id_tipo_lectura') == '2' ? 'selected' : '' }}>
                            Bajada del bus
                        </option>
                    </select>
                    @error('id_tipo_lectura')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-1"></i>
                        Registrar lectura
                    </button>
                </div>

            </div>
        </form>
    </div>

    <!-- INFORMACIÓN DEL VIAJE -->
    <div class="card stat-card p-4 mb-4">
        <h5 class="fw-bold">{{ $viaje->ruta }}</h5>

        <div class="row mt-3">
            <div class="col-md-3">
                <small class="text-secondary">Fecha</small>
                <p class="fw-semibold">{{ $viaje->fecha }}</p>
            </div>

            <div class="col-md-3">
                <small class="text-secondary">Salida</small>
                <p class="fw-semibold">{{ $viaje->hora_salida }}</p>
            </div>

            <div class="col-md-3">
                <small class="text-secondary">Llegada</small>
                <p class="fw-semibold">{{ $viaje->hora_llegada }}</p>
            </div>

            <div class="col-md-3">
                <small class="text-secondary">Bus</small>
                <p class="fw-semibold">{{ $viaje->placa }}</p>
            </div>
        </div>
    </div>

    <!-- ESTADÍSTICAS -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card stat-card p-3">
                <small class="text-secondary">Total pasajeros</small>
                <h3 class="fw-bold">{{ $totalPasajeros }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card p-3">
                <small class="text-secondary">Abordaron</small>
                <h3 class="fw-bold text-success">{{ $abordaron }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card p-3">
                <small class="text-secondary">Pendientes de subir</small>
                <h3 class="fw-bold text-warning">{{ $pendientes }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card p-3">
                <small class="text-secondary">Bajaron</small>
                <h3 class="fw-bold text-primary">{{ $bajaron }}</h3>
            </div>
        </div>

    </div>

    <!-- LISTA DE PASAJEROS -->
    <div class="card stat-card p-4">
        <h5 class="fw-bold mb-3">Lista de pasajeros</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Estudiante</th>
                        <th>Asiento</th>
                        <th>Subida</th>
                        <th>Bajada</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pasajeros as $p)
                        <tr>
                            <td>{{ $p->estudiante }}</td>

                            <td>{{ $p->numero_asiento }}</td>

                            <td>
                                @if($p->hora_subida)
                                    <span class="text-success">
                                        {{ $p->hora_subida }}
                                    </span>
                                @else
                                    <span class="text-secondary">Pendiente</span>
                                @endif
                            </td>

                            <td>
                                @if($p->hora_bajada)
                                    <span class="text-primary">
                                        {{ $p->hora_bajada }}
                                    </span>
                                @else
                                    <span class="text-secondary">Pendiente</span>
                                @endif
                            </td>

                            <td>
                                @if($p->hora_bajada)
                                    <span class="badge bg-primary">Bajó</span>
                                @elseif($p->hora_subida)
                                    <span class="badge bg-success">Abordó</span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        Pendiente
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">
                                No hay pasajeros asignados a este viaje.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

@endsection
