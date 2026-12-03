
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Simulación GPS</h2>
        <p class="text-muted">
            Registra la ubicación de la computadora como si fuera la ubicación del bus.
        </p>
    </div>

    @if(count($dispositivos) > 0)
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <div class="mb-4">
                    <label for="dispositivo" class="form-label fw-semibold">
                        Seleccionar bus
                    </label>

                    <select id="dispositivo" class="form-select">
                        <option value="">Selecciona un bus...</option>

                        @foreach($dispositivos as $dispositivo)
                            <option value="{{ $dispositivo->id_dispositivo }}">
                                {{ $dispositivo->placa }}
                                — GPS: {{ $dispositivo->codigo_dispositivo }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    <button type="button" id="btnIniciar" class="btn btn-success">
                        <i class="bi bi-geo-alt-fill me-1"></i>
                        Iniciar simulación
                    </button>

                    <button type="button" id="btnDetener" class="btn btn-danger" disabled>
                        <i class="bi bi-stop-circle me-1"></i>
                        Detener
                    </button>
                </div>

                <div class="alert alert-secondary mb-4" id="estado">
                    Simulación detenida. Selecciona un bus para comenzar.
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="bg-light rounded p-3">
                            <small class="text-muted">Latitud</small>
                            <h5 id="latitud" class="mb-0">--</h5>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="bg-light rounded p-3">
                            <small class="text-muted">Longitud</small>
                            <h5 id="longitud" class="mb-0">--</h5>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="bg-light rounded p-3">
                            <small class="text-muted">Velocidad</small>
                            <h5 id="velocidad" class="mb-0">--</h5>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <small class="text-muted" id="ultimaActualizacion">
                        Sin ubicaciones registradas en esta sesión.
                    </small>
                </div>

            </div>
        </div>
    @else
        <div class="alert alert-warning">
            No hay dispositivos GPS activos. Primero debes asignar un dispositivo
            GPS a un bus desde el apartado de Buses.
        </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const dispositivo = document.getElementById('dispositivo');
    const btnIniciar = document.getElementById('btnIniciar');
    const btnDetener = document.getElementById('btnDetener');
    const estado = document.getElementById('estado');

    let watchId = null;
    let ultimaCaptura = 0;
    let guardando = false;

    if (!btnIniciar) return;

    btnIniciar.addEventListener('click', function () {

        if (!dispositivo.value) {
            alert('Primero selecciona un bus.');
            return;
        }

        if (!navigator.geolocation) {
            estado.className = 'alert alert-danger';
            estado.textContent = 'Tu navegador no permite obtener la ubicación.';
            return;
        }

        estado.className = 'alert alert-info';
        estado.textContent = 'Solicitando permiso para acceder a la ubicación...';

        navigator.geolocation.getCurrentPosition(
            function () {

                watchId = navigator.geolocation.watchPosition(
                    guardarPosicion,
                    mostrarError,
                    {
                        enableHighAccuracy: true,
                        maximumAge: 3000,
                        timeout: 15000
                    }
                );

                btnIniciar.disabled = true;
                btnDetener.disabled = false;
                dispositivo.disabled = true;

                estado.className = 'alert alert-success';
                estado.textContent = 'Simulación GPS iniciada. Esperando ubicaciones...';
            },
            mostrarError,
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    });

    btnDetener.addEventListener('click', function () {

        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
            watchId = null;
        }

        btnIniciar.disabled = false;
        btnDetener.disabled = true;
        dispositivo.disabled = false;

        estado.className = 'alert alert-secondary';
        estado.textContent = 'Simulación detenida.';
    });

    async function guardarPosicion(position) {

        // Evita guardar ubicaciones demasiado seguidas.
        const ahora = Date.now();

        if (ahora - ultimaCaptura < 5000 || guardando) {
            return;
        }

        guardando = true;

        const lat = position.coords.latitude;
        const lng = position.coords.longitude;

        const velocidad = position.coords.speed !== null
            ? Math.max(0, position.coords.speed * 3.6)
            : null;

        document.getElementById('latitud').textContent = lat.toFixed(6);
        document.getElementById('longitud').textContent = lng.toFixed(6);

        document.getElementById('velocidad').textContent =
            velocidad !== null ? velocidad.toFixed(2) + ' km/h' : 'No disponible';

        try {

            const respuesta = await fetch(
                "{{ route('gps.ubicacion') }}",
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        id_dispositivo: dispositivo.value,
                        latitud: lat,
                        longitud: lng,
                        velocidad_kmh: velocidad
                    })
                }
            );

            const resultado = await respuesta.json();

            if (!respuesta.ok) {
                throw new Error(resultado.mensaje || 'No se pudo guardar la ubicación.');
            }

            ultimaCaptura = ahora;

            estado.className = 'alert alert-success';
            estado.textContent = resultado.mensaje;

            document.getElementById('ultimaActualizacion').textContent =
                'Última ubicación guardada: ' + new Date().toLocaleTimeString();

        } catch (error) {

            estado.className = 'alert alert-danger';
            estado.textContent = error.message;

        } finally {
            guardando = false;
        }
    }

    function mostrarError(error) {

        let mensaje = 'No se pudo obtener la ubicación.';

        switch (error.code) {
            case 1:
                mensaje = 'Permiso de ubicación denegado. Debes permitirlo en el navegador.';
                break;
            case 2:
                mensaje = 'La ubicación no está disponible en este momento.';
                break;
            case 3:
                mensaje = 'Se agotó el tiempo para obtener la ubicación.';
                break;
        }

        estado.className = 'alert alert-danger';
        estado.textContent = mensaje;

        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
            watchId = null;
        }

        btnIniciar.disabled = false;
        btnDetener.disabled = true;
        dispositivo.disabled = false;
    }

});
</script>
@endpush
