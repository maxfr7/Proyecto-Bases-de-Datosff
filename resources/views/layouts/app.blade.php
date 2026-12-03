
<!DOCTYPE html>
<html lang="es">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Transporte Escolar')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<div class="d-flex">

    <!-- MENÚ LATERAL -->
    <aside class="sidebar p-3">

        <div class="mb-5">
            <h4 class="text-white fw-bold">
                <i class="bi bi-bus-front"></i>
                RutaFácil
            </h4>

            <small class="text-secondary">
                Sistema de gestión
            </small>
        </div>

        <small class="text-uppercase text-secondary fw-bold">
            Principal
        </small>

        <nav class="nav flex-column mt-2">

            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <i class="bi bi-grid me-2"></i>
                Dashboard
            </a>

        </nav>

        <small class="text-uppercase text-secondary fw-bold mt-4 d-block">
            Administración
        </small>

        <nav class="nav flex-column mt-2">

            <a href="{{ route('clientes.index') }}"
                 class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Clientes
            </a>
            <a href="{{ route('estudiantes.index') }}"
               class="nav-link {{ request()->routeIs('estudiantes.*') ? 'active' : '' }}">

                <i class="bi bi-people me-2"></i>
                Estudiantes
            </a>

            <a href="{{ route('trabajadores.index') }}"
            class="nav-link {{ request()->routeIs('trabajadores.*', 'conductores.*', 'tripulantes.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i>
                Trabajadores
            </a>

            <a href="{{ route('buses.index') }}" class="nav-link">
                <i class="bi bi-bus-front me-2"></i>
                Buses
            </a>

            <a href="{{ route('rutas.index') }}" class="nav-link">
                <i class="bi bi-signpost-2 me-2"></i>
                Rutas
            </a>

            <a href="{{ route('reservas.index') }}" class="nav-link">
                <i class="bi bi-calendar-check"></i>
                Reservas
            </a>

            <a href="{{ route('contratos.index') }}" class="nav-link">
                <i class="bi bi-file-earmark-text"></i>
                Contratos
            </a>
            <a href="{{ route('fotografias.index') }}"
                class="nav-link">
                <i class="bi bi-images"></i>
                Fotografías
            </a>
            <a href="{{ route('documentos.index') }}"
                class="nav-link {{ request()->routeIs('documentos.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text me-2"></i>
                Documentos
            </a>
            <a href="{{ route('gps.index') }}" class="nav-link">
                <i class="bi bi-geo-alt me-2"></i>
                Simulación GPS
            </a>
            <a href="{{ route('usuarios.index') }}"
            class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                <i class="bi bi-person-lock"></i>
                <span>Control de usuarios</span>
            </a>


        </nav>

        <div class="mt-5">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="btn btn-outline-light w-100">

                    <i class="bi bi-box-arrow-right me-2"></i>
                    Cerrar sesión

                </button>
            </form>

        </div>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="flex-grow-1 p-4">

        <!-- ENCABEZADO -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h5 class="fw-bold mb-0">
                    Sistema de Transporte Escolar
                </h5>

                <small class="text-secondary">
                    Panel administrativo
                </small>
            </div>

            <div class="text-end">
                <span class="fw-semibold">
                    {{ session('usuario.nombre_usuario') }}
                </span>

                <br>

                <small class="text-secondary">
                    Administrador
                </small>
            </div>

        </div>

        <hr>

        <!-- AQUÍ SE CARGAN LAS DEMÁS VISTAS -->
        @yield('content')

    </main>

</div>
@stack('scripts')
</body>
</html>
