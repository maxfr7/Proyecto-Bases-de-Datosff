
@extends('layouts.cliente')

@section('titulo', 'Inicio')

@section('estilos')
<style>
    .welcome-card {
        background: linear-gradient(120deg, #172554, #2563eb);
        color: white;
        border-radius: 18px;
        padding: 35px;
        position: relative;
        overflow: hidden;
    }

    .welcome-card::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        right: -55px;
        top: -75px;
    }

    .welcome-icon {
        font-size: 85px;
        opacity: .9;
    }

    .stat-card {
        border: none;
        border-radius: 16px;
        transition: transform .2s, box-shadow .2s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,.09);
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 25px;
    }

    .quick-card {
        border: 1px solid #e5e7eb;
        border-radius: 15px;
        transition: .2s;
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .quick-card:hover {
        border-color: #2563eb;
        transform: translateY(-3px);
        color: #2563eb;
    }

    .quick-icon {
        font-size: 27px;
        color: #2563eb;
    }
</style>
@endsection

@section('contenido')

@php
    $nombre = $cliente->nombre1 . ' ' . $cliente->apellido1;
@endphp

<!-- Bienvenida -->
<div class="welcome-card mb-4 shadow-sm">
    <div class="row align-items-center position-relative" style="z-index:1">

        <div class="col-md-8">
            <span class="badge bg-light text-primary mb-3">
                PORTAL DEL CLIENTE
            </span>

            <h2 class="fw-bold mb-2">
                ¡Hola, {{ $cliente->nombre1 }}! 👋
            </h2>

            <p class="mb-4" style="opacity:.85">
                Bienvenido a RutaFácil. Desde aquí puedes administrar
                los servicios de transporte escolar de tus hijos.
            </p>


        </div>

        <div class="col-md-4 text-center d-none d-md-block">
            <i class="bi bi-bus-front-fill welcome-icon"></i>
        </div>

    </div>
</div>

<!-- Estadísticas -->
<div class="mb-3">
    <h5 class="fw-bold mb-1">Resumen de mi cuenta</h5>
    <p class="text-muted small">Información general de tus servicios.</p>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="card stat-card shadow-sm p-4 h-100">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-2">Mis estudiantes</p>
                    <h2 class="fw-bold mb-0">
                        {{ $cantidadEstudiantes }}
                    </h2>
                    <small class="text-muted">Estudiantes registrados</small>
                </div>

                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>

            </div>

            <a href="{{ route('cliente.estudiantes') }}"
               class="btn btn-outline-primary mt-4">
                Consultar estudiantes
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card stat-card shadow-sm p-4 h-100">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-2">Reservas activas</p>
                    <h2 class="fw-bold mb-0">
                        {{ $cantidadReservas }}
                    </h2>
                    <small class="text-muted">Reservas actualmente activas</small>
                </div>

                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>

            </div>

            <a href="{{ route('cliente.reservas') }}"
               class="btn btn-outline-success mt-4">
                Consultar reservas
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>

</div>

<!-- Accesos rápidos -->
<div class="mb-3">
    <h5 class="fw-bold mb-1">Accesos rápidos</h5>
    <p class="text-muted small">
        Accede fácilmente a las diferentes secciones de tu cuenta.
    </p>
</div>

<div class="row g-3">

    <div class="col-md-4">
        <a href="{{ route('cliente.estudiantes') }}"
           class="quick-card p-3 h-100">
            <i class="bi bi-person-vcard quick-icon"></i>
            <h6 class="fw-bold mt-3">Mis estudiantes</h6>
            <p class="text-muted small mb-0">
                Consulta la información de tus hijos.
            </p>
        </a>
    </div>

    <div class="col-md-4">
    <a href="{{ route('cliente.rutas') }}"
       class="quick-card p-3 h-100">

        <i class="bi bi-map quick-icon"></i>

        <h6 class="fw-bold mt-3">Explorar rutas</h6>

        <p class="text-muted small mb-0">
            Descubre otras opciones de transporte escolar.
        </p>

    </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('cliente.reservas') }}"
           class="quick-card p-3 h-100">
            <i class="bi bi-calendar-week quick-icon"></i>
            <h6 class="fw-bold mt-3">Mis reservas</h6>
            <p class="text-muted small mb-0">
                Revisa horarios y asientos reservados.
            </p>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('cliente.viajes') }}"
           class="quick-card p-3 h-100">
            <i class="bi bi-bus-front quick-icon"></i>
            <h6 class="fw-bold mt-3">Seguimiento de viajes</h6>
            <p class="text-muted small mb-0">
                Consulta el estado de los viajes escolares.
            </p>
        </a>
    </div>

</div>

<!-- Información -->
<div class="card border-0 shadow-sm p-4 mt-4">
    <div class="d-flex align-items-start gap-3">
        <div class="stat-icon bg-info-subtle text-info">
            <i class="bi bi-info-circle-fill"></i>
        </div>

        <div>
            <h6 class="fw-bold">¡Tu tranquilidad es nuestra prioridad!</h6>
            <p class="text-muted small mb-0">
                En RutaFácil puedes consultar los servicios contratados,
                revisar las reservas y dar seguimiento al transporte
                escolar de tus hijos desde un solo lugar.
            </p>
        </div>
    </div>
</div>

@endsection
