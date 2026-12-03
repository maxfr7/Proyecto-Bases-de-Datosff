
<!DOCTYPE html>
<html lang="es">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Portal del cliente') - RutaFácil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #172554;
            color: white;
            padding: 25px 18px;
            z-index: 1000;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #2563eb;
            color: white;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
            padding: 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }
        }
    </style>

    @yield('estilos')
</head>

<body>

    <aside class="sidebar">
        <div class="brand">
            <i class="bi bi-bus-front"></i> RutaFácil
        </div>

        <nav class="nav flex-column">

            <a href="{{ route('cliente.inicio') }}"
               class="nav-link {{ request()->routeIs('cliente.inicio') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i> Inicio
            </a>
            <a href="{{ route('cliente.rutas') }}"
            class="nav-link {{ request()->routeIs('cliente.rutas') ? 'active' : '' }}">
                <i class="bi bi-map me-2"></i>
                Explorar rutas
            </a>

            <a href="{{ route('cliente.estudiantes') }}"
               class="nav-link {{ request()->routeIs('cliente.estudiantes*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Mis estudiantes
            </a>

            <a href="{{ route('cliente.reservas') }}"
               class="nav-link {{ request()->routeIs('cliente.reservas') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Mis reservas
            </a>

            <a href="{{ route('cliente.viajes') }}"
               class="nav-link {{ request()->routeIs('cliente.viajes') ? 'active' : '' }}">
                <i class="bi bi-bus-front"></i> Seguimiento de viajes
            </a>

            <a href="{{ route('cliente.contratos') }}"
               class="nav-link {{ request()->routeIs('cliente.contratos') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Mi contrato
            </a>



            <hr class="border-secondary">



        </nav>
    </aside>


<main style="margin-left: 250px; width: calc(100% - 250px); min-height: 100vh;">

    <!-- Barra superior -->
    <div class="d-flex justify-content-end align-items-center bg-white border-bottom px-4 py-3">

        <div class="dropdown">

            <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">

                <i class="bi bi-person-circle fs-4 text-primary"></i>

                <span class="fw-semibold">
                    {{ session('usuario')['nombre_usuario'] }}
                </span>

            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                <li>
                    <a class="dropdown-item" href="{{ route('cliente.perfil') }}">
                        <i class="bi bi-person me-2"></i>
                        Mi perfil
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Cerrar sesión
                        </button>
                    </form>
                </li>

            </ul>

        </div>

    </div>

    <!-- Contenido de cada página -->
    <div class="p-4">
        @yield('contenido')
    </div>

</main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

</body>
</html>
