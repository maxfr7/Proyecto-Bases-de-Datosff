
@extends('layouts.cliente')

@section('titulo', 'Mis estudiantes')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Mis estudiantes</h2>
        <p class="text-muted mb-0">
            Consulta la información de los estudiantes asociados a tu cuenta.
        </p>
    </div>

    <span class="badge bg-primary fs-6">
        {{ count($estudiantes) }} estudiantes
    </span>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        @if(count($estudiantes) > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Estudiante</th>
                            <th>Escuela</th>
                            <th>Grado</th>
                            <th>Fecha de nacimiento</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($estudiantes as $estudiante)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $estudiante->nombre_completo }}
                                </td>

                                <td>
                                    {{ $estudiante->escuela }}
                                </td>

                                <td>
                                    {{ $estudiante->grado ?? 'No asignado' }}
                                </td>

                                <td>
                                    {{ $estudiante->fecha_nacimiento
                                        ? date('d/m/Y', strtotime($estudiante->fecha_nacimiento))
                                        : 'No registrada' }}
                                </td>

                                <td>
                                    @if($estudiante->activo)
                                        <span class="badge bg-success">
                                            Activo
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Inactivo
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <div class="text-center py-5">
                <i class="bi bi-people fs-1 text-muted"></i>

                <h5 class="fw-bold mt-3">
                    No tienes estudiantes registrados
                </h5>

                <p class="text-muted mb-0">
                    Cuando tengas estudiantes asociados a tu cuenta,
                    aparecerán en esta sección.
                </p>
            </div>

        @endif

    </div>
</div>

@endsection
