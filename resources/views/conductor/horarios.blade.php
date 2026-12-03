
@extends('layouts.conductor')

@section('titulo', 'Mis horarios')

@section('contenido')

    <div class="mb-4">
        <h3 class="fw-bold">Mis horarios</h3>
        <p class="text-secondary">
            Consulta tus días y horarios de trabajo asignados.
        </p>
    </div>

    <div class="card p-4 shadow-sm border-0">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Horarios asignados</h5>

            <span class="badge bg-primary">
                {{ count($horarios) }} horarios
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Día</th>
                        <th>Ruta</th>
                        <th>Origen</th>
                        <th>Destino</th>
                        <th>Salida</th>
                        <th>Llegada</th>
                        <th>Bus</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($horarios as $h)
                        <tr>
                            <td class="fw-semibold">{{ $h->dia }}</td>
                            <td>{{ $h->ruta }}</td>
                            <td>{{ $h->punto_origen }}</td>
                            <td>{{ $h->punto_destino }}</td>
                            <td>{{ $h->hora_salida }}</td>
                            <td>{{ $h->hora_llegada }}</td>
                            <td>{{ $h->placa }}</td>

                            <td>
                                @if($h->activo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">
                                <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>
                                No tienes horarios asignados actualmente.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

@endsection
