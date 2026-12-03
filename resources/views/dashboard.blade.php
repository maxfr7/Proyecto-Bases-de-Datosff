
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- ENCABEZADO --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <span class="text-primary fw-semibold small">
            <i class="bi bi-grid-1x2-fill me-1"></i> PANEL DE CONTROL
        </span>

        <h2 class="fw-bold mb-1 mt-2">¡Bienvenido a RutaFácil!</h2>

        <p class="text-secondary mb-0">
            Aquí tienes el resumen general de tu sistema de transporte escolar.
        </p>
    </div>

    <div class="d-flex align-items-center gap-2 bg-white border rounded-3 px-3 py-2 shadow-sm">
        <i class="bi bi-calendar3 text-primary fs-5"></i>
        <div>
            <small class="text-secondary d-block">Fecha actual</small>
            <strong>{{ now()->format('d/m/Y') }}</strong>
        </div>
    </div>
</div>

{{-- INDICADORES PRINCIPALES --}}
<div class="row g-3 mb-4">

    {{-- CLIENTES --}}
    <div class="col-sm-6 col-xl">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-secondary small fw-semibold">Clientes</span>
                    <div class="rounded-3 p-2 bg-primary bg-opacity-10">
                        <i class="bi bi-people-fill text-primary fs-4"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-1">{{ $clientes }}</h2>
                <small class="text-secondary">Padres y responsables</small>
            </div>
        </div>
    </div>

    {{-- ESTUDIANTES --}}
    <div class="col-sm-6 col-xl">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-secondary small fw-semibold">Estudiantes</span>
                    <div class="rounded-3 p-2 bg-info bg-opacity-10">
                        <i class="bi bi-backpack-fill text-info fs-4"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-1">{{ $estudiantes }}</h2>
                <small class="text-secondary">Total registrados</small>
            </div>
        </div>
    </div>

    {{-- CONDUCTORES --}}
    <div class="col-sm-6 col-xl">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-secondary small fw-semibold">Conductores</span>
                    <div class="rounded-3 p-2 bg-success bg-opacity-10">
                        <i class="bi bi-person-badge-fill text-success fs-4"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-1">{{ $conductores }}</h2>
                <small class="text-secondary">Total registrados</small>
            </div>
        </div>
    </div>

    {{-- BUSES --}}
    <div class="col-sm-6 col-xl">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-secondary small fw-semibold">Buses</span>
                    <div class="rounded-3 p-2 bg-warning bg-opacity-10">
                        <i class="bi bi-bus-front-fill text-warning fs-4"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-1">{{ $buses }}</h2>
                <small class="text-secondary">Total registrados</small>
            </div>
        </div>
    </div>

    {{-- RESERVAS --}}
    <div class="col-sm-6 col-xl">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-secondary small fw-semibold">Reservas</span>
                    <div class="rounded-3 p-2 bg-danger bg-opacity-10">
                        <i class="bi bi-calendar-check-fill text-danger fs-4"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-1">{{ $reservas }}</h2>
                <small class="text-secondary">Total registradas</small>
            </div>
        </div>
    </div>

</div>

{{-- CONTENIDO INFORMATIVO --}}
<div class="row g-3 mb-4">

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10">
                        <i class="bi bi-shield-check text-primary fs-3"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Administración del transporte escolar</h5>
                        <small class="text-secondary">Todo lo que necesitas en un solo lugar</small>
                    </div>
                </div>

                <p class="text-secondary mb-0">
                    Desde RutaFácil puedes gestionar los clientes y sus estudiantes,
                    organizar conductores y vehículos, configurar rutas y horarios,
                    administrar contratos y reservas, y supervisar los viajes del servicio.
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-database-check text-success fs-4"></i>
                    <h5 class="fw-bold mb-0">Estado de conexión</h5>
                </div>

                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill bg-success">
                        <i class="bi bi-check-circle-fill me-1"></i> Conectado
                    </span>
                    <span class="text-secondary small">MySQL</span>
                </div>

                <small class="text-secondary">
                    El sistema está utilizando su conexión a la base de datos.
                </small>
            </div>
        </div>
    </div>

</div>

{{-- MÓDULOS DEL SISTEMA --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-1">Módulos del sistema</h5>
        <p class="text-secondary small mb-0">
            Accesos a las principales áreas administrativas.
        </p>
    </div>
</div>

<div class="row g-3">

    @php
        $modulos = [
            ['nombre' => 'Clientes', 'descripcion' => 'Padres y responsables', 'icono' => 'bi-people', 'color' => 'primary', 'url' => '/admin/clientes'],
            ['nombre' => 'Estudiantes', 'descripcion' => 'Registro de estudiantes', 'icono' => 'bi-backpack', 'color' => 'info', 'url' => '/admin/estudiantes'],
            ['nombre' => 'Conductores', 'descripcion' => 'Personal de conducción', 'icono' => 'bi-person-badge', 'color' => 'success', 'url' => '/admin/conductores'],
            ['nombre' => 'Buses', 'descripcion' => 'Vehículos del servicio', 'icono' => 'bi-bus-front', 'color' => 'warning', 'url' => '/admin/buses'],
            ['nombre' => 'Rutas', 'descripcion' => 'Recorridos escolares', 'icono' => 'bi-signpost-2', 'color' => 'primary', 'url' => '/admin/rutas'],
            ['nombre' => 'Horarios', 'descripcion' => 'Organización de horarios', 'icono' => 'bi-clock', 'color' => 'info', 'url' => '/admin/horarios'],
            ['nombre' => 'Reservas', 'descripcion' => 'Gestión de reservas', 'icono' => 'bi-calendar-check', 'color' => 'danger', 'url' => '/admin/reservas'],
            ['nombre' => 'Contratos', 'descripcion' => 'Acuerdos del servicio', 'icono' => 'bi-file-earmark-text', 'color' => 'success', 'url' => '/admin/contratos'],
            ['nombre' => 'Viajes', 'descripcion' => 'Seguimiento de viajes', 'icono' => 'bi-geo-alt', 'color' => 'primary', 'url' => '/admin/viajes'],
            ['nombre' => 'Documentos', 'descripcion' => 'Documentación registrada', 'icono' => 'bi-folder2-open', 'color' => 'warning', 'url' => '/admin/documentos'],
            ['nombre' => 'Fotografías', 'descripcion' => 'Imágenes de buses y personal', 'icono' => 'bi-images', 'color' => 'info', 'url' => '/admin/fotografias'],
        ];
    @endphp

    @foreach($modulos as $modulo)
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <a href="{{ url($modulo['url']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 dashboard-module">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 p-3 bg-{{ $modulo['color'] }} bg-opacity-10">
                                <i class="bi {{ $modulo['icono'] }} text-{{ $modulo['color'] }} fs-4"></i>
                            </div>

                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1">
                                    {{ $modulo['nombre'] }}
                                </h6>
                                <small class="text-secondary">
                                    {{ $modulo['descripcion'] }}
                                </small>
                            </div>

                            <i class="bi bi-arrow-up-right text-secondary"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach

</div>

<style>
    .stat-card,
    .dashboard-module {
        border-radius: 14px;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .stat-card:hover,
    .dashboard-module:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, .08) !important;
    }

    .dashboard-module {
        background: #fff;
    }
</style>

@endsection
