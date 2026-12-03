<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inicia sesión | Transporte Escolar</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <script src="{{ asset('js/login.js') }}" defer></script>
</head>
<body>
    <main class="login-layout">
        <section class="welcome" aria-labelledby="welcome-title">
            <img class="circle circle--790" src="{{ asset('assets/27661.svg') }}" alt="">
            <img class="circle circle--610" src="{{ asset('assets/349c6.svg') }}" alt="">
            <img class="circle circle--430" src="{{ asset('assets/e84ee.svg') }}" alt="">
            <img class="circle circle--250" src="{{ asset('assets/92b91.svg') }}" alt="">

            <div class="welcome__intro">
                <p class="eyebrow">TRANSPORTE ESCOLAR</p>
                <h1 id="welcome-title">Al cole, con<br>tranquilidad.</h1>
                <p class="welcome__copy">Un viaje lleno de confianza para ellos.<br>Más tranquilidad para ti.</p>
            </div>

            <aside class="welcome__note">
                <strong>Pequeños viajeros, grandes aventuras.</strong>
                <span>De casa al cole, cada día.</span>
            </aside>

            <p class="welcome__footer">SU CAMINO AL COLE EMPIEZA AQUÍ.</p>
        </section>

        <section class="access" aria-labelledby="login-title">


            <div class="login-card">
                <header class="login-card__header">
                    <h2 id="login-title">Inicia sesión</h2>
                    <p>Tu espacio te está esperando.</p>
                </header>

                @if (session('status'))
                    <p class="form-message form-message--success" role="status">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('login.validar') }}" novalidate>
                    @csrf

                    <div class="field">
    			<label for="nombre_usuario">Nombre de usuario</label>
    			<input
			        id="nombre_usuario"
        			name="nombre_usuario"
        			type="text"
        			value="{{ old('nombre_usuario') }}"
        			placeholder="Introduce tu usuario"
        			autocomplete="username"
        			required
    			>

			@error('nombre_usuario')
        			<span class="field__error">{{ $message }}</span>
    			@enderror
		    </div>

                    <div class="field">
                        <label for="password">Contraseña</label>
                        <div class="password-control">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Introduce tu contraseña"
                                autocomplete="current-password"
                                required
                                aria-describedby="@error('password') password-error @enderror"
                            >
                            <button type="button" class="password-toggle" aria-controls="password" aria-pressed="false">
                                Mostrar
                            </button>
                        </div>
                        @error('password')
                            <span class="field__error" id="password-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="login-options">
                        <label class="remember">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                            <span>Recordarme</span>
                        </label>

                    </div>

                    <div class="actions">
                        <button class="button button--primary" type="submit">Iniciar sesión</button>
                    </div>
                </form>

                <p class="legal">
                    Al continuar, aceptas nuestros <a href="#terminos">Términos de servicio</a><br>
                    y nuestra <a href="#privacidad">Política de privacidad</a>.
                </p>
            </div>


        </section>
    </main>
</body>
</html>
