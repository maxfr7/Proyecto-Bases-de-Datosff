
@extends('layouts.cliente')

@section('titulo', 'Mi contrato')

@section('contenido')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Mi contrato</h3>
    <p class="text-secondary mb-0">
        Consulta tus contratos y los servicios de transporte asociados.
    </p>
</div>

@if(count($contratos) > 0)

    <div class="row g-4">

        @foreach($contratos as $contrato)

            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100"
                     style="border-radius: 15px;">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between
                                    align-items-center mb-3">

                            <div>
                                <small class="text-secondary">
                                    Número de contrato
                                </small>

                                <h4 class="fw-bold mb-0">
                                    #{{ $contrato->id_contrato }}
                                </h4>
                            </div>

                            @if(strtolower($contrato->estado) == 'activo')
                                <span class="badge bg-success">
                                    {{ ucfirst($contrato->estado) }}
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    {{ ucfirst($contrato->estado) }}
                                </span>
                            @endif

                        </div>

                        <hr>
                        <div class="d-flex justify-content-end mb-3">

                            <a href="{{ route('cliente.contratos.ver', $contrato->id_contrato) }}"
                            class="btn btn-outline-primary">

                                <i class="bi bi-eye me-1"></i>
                                Administrar contrato

                            </a>

                        </div>
                        <div class="row g-3 mb-3">

                            <div class="col-6">
                                <small class="text-secondary">
                                    Fecha de inicio
                                </small>

                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($contrato->fecha_inicio)->format('d/m/Y') }}
                                </div>
                            </div>

                            <div class="col-6">
                                <small class="text-secondary">
                                    Fecha de finalización
                                </small>

                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($contrato->fecha_fin)->format('d/m/Y') }}
                                </div>
                            </div>

                            <div class="col-6">
                                <small class="text-secondary">
                                    Estudiantes activos
                                </small>

                                <div class="fw-semibold">
                                    <i class="bi bi-people me-1"></i>
                                    {{ $contrato->cantidad_estudiantes }}
                                </div>
                            </div>

                            <div class="col-6">
                                <small class="text-secondary">
                                    Total del contrato
                                </small>

                                <div class="fw-bold text-primary fs-5">
                                    L. {{ number_format($contrato->total, 2) }}
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="card border-0 shadow-sm text-center p-5"
         style="border-radius: 15px;">

        <i class="bi bi-file-earmark-text text-secondary"
           style="font-size: 55px;"></i>

        <h5 class="fw-bold mt-3">
            No tienes contratos registrados
        </h5>

        <p class="text-secondary mb-0">
            Cuando tengas un contrato asociado a tu cuenta,
            aparecerá aquí.
        </p>

    </div>

@endif

@endsection
