
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'Panel del conductor') | RutaFácil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #172554;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            z-index: 1000;
        }

        .sidebar .brand {
            font-size: 23px;
            font-weight: bold;
            padding: 0 15px;
            margin-bottom: 40px;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #2563eb;
            color: white;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 40px;
        }

        .card {
            border-radius: 12px;
        }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 15px;
            right: 15px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .sidebar .brand {
                margin-bottom: 15px;
            }

            .logout {
                position: static;
                margin-top: 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 25px 15px;
            }
        }
    </style>

    @yield('estilos')
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-bus-front-fill me-2"></i>
            RutaFácil
        </div>

        <div class="text-uppercase small text-secondary px-3 mb-3">
            Menú principal
        </div>

        <nav class="nav flex-column">

            <a href="{{ route('conductor.inicio') }}"
            class="nav-link {{ request()->routeIs('conductor.inicio') ? 'active' : '' }}">
                <i class="bi bi-house"></i> Inicio
            </a>

            <a href="{{ route('conductor.viajes') }}"
            class="nav-link {{ request()->routeIs('conductor.viajes') || request()->routeIs('conductor.viajes.*') ? 'active' : '' }}">
                <i class="bi bi-bus-front"></i> Mis viajes
            </a>

            <a href="{{ route('conductor.horarios') }}"
            class="nav-link {{ request()->routeIs('conductor.horarios') ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i> Mis horarios
            </a>



        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100">
                <i class="bi bi-box-arrow-left me-2"></i>
                Cerrar sesión
            </button>
        </form>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-content">

        @yield('contenido')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

</body>
</html>
