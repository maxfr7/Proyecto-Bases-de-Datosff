
@extends('layouts.cliente')

@section('titulo', 'Administrar contrato')

@section('contenido')

<div class="mb-4">

    <a href="{{ route('cliente.contratos') }}"
       class="text-decoration-none">

        <i class="bi bi-arrow-left"></i>
        Volver a mis contratos

    </a>

    <div class="d-flex justify-content-between align-items-center mt-3">

        <div>
            <h3 class="fw-bold mb-1">
                Contrato #{{ $contrato->id_contrato }}
            </h3>

            <p class="text-secondary mb-0">
                Consulta y administra los servicios de este contrato.
            </p>
        </div>

        @if(strtolower($contrato->estado) == 'activo')
            <span class="badge bg-success fs-6">
                Activo
            </span>
        @else
            <span class="badge bg-secondary fs-6">
                {{ ucfirst($contrato->estado) }}
            </span>
        @endif

    </div>

</div>

<div class="card border-0 shadow-sm mb-4"
     style="border-radius: 15px;">

    <div class="card-body p-4">

        <div class="row g-3">

            <div class="col-md-4">
                <small class="text-secondary">Fecha de inicio</small>
                <div class="fw-semibold">
                    {{ \Carbon\Carbon::parse($contrato->fecha_inicio)->format('d/m/Y') }}
                </div>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Fecha de finalización</small>
                <div class="fw-semibold">
                    {{ \Carbon\Carbon::parse($contrato->fecha_fin)->format('d/m/Y') }}
                </div>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Servicios registrados</small>
                <div class="fw-semibold">
                    {{ count($detalles) }}
                </div>
            </div>

        </div>

    </div>

</div>

<div class="d-flex justify-content-between align-items-center mb-3">

    <h5 class="fw-bold mb-0">
        <i class="bi bi-bus-front me-2"></i>
        Servicios contratados
    </h5>

    @if(strtolower($contrato->estado) == 'activo')
        <a href="{{ route('cliente.contratos.detalle.crear', $contrato->id_contrato) }}"
        class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Agregar estudiante
        </a>
    @endif

</div>

@if(count($detalles) > 0)

    <div class="row g-3">

        @foreach($detalles as $detalle)

            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100"
                     style="border-radius: 15px;">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between mb-3">

                            <h6 class="fw-bold mb-0">
                                {{ $detalle->estudiante }}
                            </h6>

                            @if($detalle->activo)
                                <span class="badge bg-success">
                                    Activo
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Inactivo
                                </span>
                            @endif

                        </div>

                        <div class="mb-3">

                            <small class="text-secondary">
                                Ruta
                            </small>

                            <div class="fw-semibold">
                                {{ $detalle->ruta }}
                            </div>

                            <small class="text-secondary">
                                {{ $detalle->punto_origen }}
                                <i class="bi bi-arrow-right mx-1"></i>
                                {{ $detalle->punto_destino }}
                            </small>

                        </div>

                        <div class="row g-3">

                            <div class="col-6">
                                <small class="text-secondary">
                                    Modalidad
                                </small>

                                <div class="fw-semibold">
                                    {{ $detalle->modalidad }}
                                </div>
                            </div>

                            <div class="col-6">
                                <small class="text-secondary">
                                    Cantidad de períodos
                                </small>

                                <div class="fw-semibold">
                                    {{ $detalle->cantidad_periodos }}
                                </div>
                            </div>

                            <div class="col-6">
                                <small class="text-secondary">
                                    Inicio del servicio
                                </small>

                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($detalle->fecha_inicio)->format('d/m/Y') }}
                                </div>
                            </div>

                            <div class="col-6">
                                <small class="text-secondary">
                                    Fin del servicio
                                </small>

                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($detalle->fecha_fin)->format('d/m/Y') }}
                                </div>
                            </div>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">

                            <span class="text-secondary">
                                Total del servicio
                            </span>

                            <span class="fw-bold text-primary">
                                L. {{ number_format($detalle->total, 2) }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="card border-0 shadow-sm text-center p-5"
         style="border-radius: 15px;">

        <i class="bi bi-bus-front text-secondary"
           style="font-size: 50px;"></i>

        <h5 class="fw-bold mt-3">
            Todavía no tienes servicios
        </h5>

        <p class="text-secondary mb-0">
            Aquí aparecerán los estudiantes y servicios asociados a este contrato.
        </p>

    </div>

@endif

@endsection
