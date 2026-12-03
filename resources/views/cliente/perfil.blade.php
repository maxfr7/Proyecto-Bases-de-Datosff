
@extends('layouts.cliente')

@section('titulo', 'Mi perfil')

@section('contenido')

<div class="mb-4">
    <h2 class="fw-bold mb-1">Mi perfil</h2>
    <p class="text-muted mb-0">
        Consulta tu información personal y datos de contacto.
    </p>
</div>

<div class="row g-4">

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm text-center p-4">

            <div class="mb-3">
                <i class="bi bi-person-circle text-primary"
                   style="font-size: 90px;"></i>
            </div>

            <h4 class="fw-bold">
                {{ $cliente->nombre1 }}
                {{ $cliente->nombre2 }}
                {{ $cliente->apellido1 }}
                {{ $cliente->apellido2 }}
            </h4>

            <span class="badge bg-primary mx-auto">
                Cliente
            </span>

            <p class="text-muted small mt-3 mb-0">
                Usuario de RutaFácil
            </p>

        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-person-lines-fill text-primary me-2"></i>
                Información personal
            </h5>

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small">Primer nombre</label>
                    <p class="fw-semibold">
                        {{ $cliente->nombre1 }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Segundo nombre</label>
                    <p class="fw-semibold">
                        {{ $cliente->nombre2 ?? 'No registrado' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Primer apellido</label>
                    <p class="fw-semibold">
                        {{ $cliente->apellido1 }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Segundo apellido</label>
                    <p class="fw-semibold">
                        {{ $cliente->apellido2 ?? 'No registrado' }}
                    </p>
                </div>

            </div>

            <hr class="my-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-telephone text-primary me-2"></i>
                Información de contacto
            </h5>

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small">Teléfono</label>
                    <p class="fw-semibold">
                        {{ $cliente->telefono ?? 'No registrado' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Correo electrónico</label>
                    <p class="fw-semibold">
                        {{ $cliente->correo ?? 'No registrado' }}
                    </p>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Dirección</label>
                    <p class="fw-semibold">
                        {{ $cliente->direccion ?? 'No registrada' }}
                    </p>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
