
@extends('layouts.cliente')

@section('titulo', 'Seguimiento de viajes')

@section('contenido')

<div class="mb-4">
    <h2 class="fw-bold mb-1">Seguimiento de viajes</h2>
    <p class="text-muted mb-0">
        Consulta los recorridos y las lecturas de tus estudiantes.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        @if(count($viajes) > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Estudiante</th>
                            <th>Fecha</th>
                            <th>Ruta</th>
                            <th>Horario</th>
                            <th>Bus</th>
                            <th>Estado del viaje</th>
                            <th>Última lectura RFID</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($viajes as $viaje)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $viaje->estudiante }}
                                </td>

                                <td>
                                    {{ date('d/m/Y', strtotime($viaje->fecha)) }}
                                </td>

                                <td>
                                    {{ $viaje->ruta }}
                                </td>

                                <td>
                                    {{ date('h:i A', strtotime($viaje->hora_salida)) }}
                                    <br>
                                    <small class="text-muted">
                                        {{ date('h:i A', strtotime($viaje->hora_llegada)) }}
                                    </small>
                                </td>

                                <td>
                                    {{ $viaje->placa }}
                                </td>

                                <td>
                                    @if($viaje->estado_viaje == 'programado')
                                        <span class="badge bg-primary">Programado</span>
                                    @elseif($viaje->estado_viaje == 'en_curso')
                                        <span class="badge bg-warning text-dark">En curso</span>
                                    @elseif($viaje->estado_viaje == 'finalizado')
                                        <span class="badge bg-success">Finalizado</span>
                                    @else
                                        <span class="badge bg-danger">
                                            {{ ucfirst($viaje->estado_viaje) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($viaje->ultima_lectura)
                                        @if($viaje->ultima_lectura == 'subida')
                                            <span class="badge bg-success">
                                                <i class="bi bi-box-arrow-in-right"></i>
                                                Subió
                                            </span>
                                        @else
                                            <span class="badge bg-info text-dark">
                                                <i class="bi bi-box-arrow-right"></i>
                                                Bajó
                                            </span>
                                        @endif

                                        <div class="small text-muted mt-1">
                                            {{ date('d/m/Y h:i A', strtotime($viaje->fecha_lectura)) }}
                                        </div>
                                    @else
                                        <span class="text-muted small">
                                            Sin lecturas
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <div class="text-center py-5">
                <i class="bi bi-bus-front fs-1 text-muted"></i>

                <h5 class="fw-bold mt-3">
                    No hay viajes registrados
                </h5>

                <p class="text-muted mb-0">
                    Cuando existan viajes correspondientes a las reservas
                    de tus estudiantes, aparecerán aquí.
                </p>
            </div>

        @endif

    </div>
</div>


{{-- MAPA GPS --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">

        <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-geo-alt-fill text-primary fs-4"></i>
            <div>
                <h5 class="fw-bold mb-0">Ubicación de los buses</h5>
                <small class="text-muted">
                    Última posición GPS registrada
                </small>
            </div>
        </div>

@if(count($ubicacionesGps) > 0)

    <div id="mapaGps" style="height: 400px;"></div>

@else

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        No hay buses realizando viajes en este momento.
    </div>

@endif

    </div>
</div>

@if(count($ubicacionesGps) > 0)

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const elementoMapa = document.getElementById('mapaGps');
            const errorMapa = document.getElementById('errorMapa');
            const sinCoordenadas = document.getElementById('sinCoordenadas');

            if (!elementoMapa) return;

            // Comprobar que Leaflet se haya cargado.
            if (typeof L === 'undefined') {
                errorMapa.classList.remove('d-none');
                return;
            }

            try {

                const ubicaciones = @json($ubicacionesGps);

                const mapa = L.map('mapaGps');

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(mapa);

                const marcadores = [];

                ubicaciones.forEach(function (bus) {

                    const lat = Number(bus.latitud);
                    const lng = Number(bus.longitud);

                    // Validar coordenadas.
                    if (
                        !Number.isFinite(lat) ||
                        !Number.isFinite(lng) ||
                        lat < -90 || lat > 90 ||
                        lng < -180 || lng > 180
                    ) {
                        return;
                    }

                    const marcador = L.marker([lat, lng]).addTo(mapa);

                    marcador.bindPopup(`
                        <strong>Bus: ${bus.placa}</strong><br>
                        Velocidad: ${bus.velocidad_kmh ?? 'No registrada'} km/h<br>
                        Última actualización: ${bus.registrado_en}
                    `);

                    marcadores.push([lat, lng]);
                });

                if (marcadores.length > 0) {
                    mapa.fitBounds(marcadores, {
                        padding: [30, 30],
                        maxZoom: 16
                    });
                } else {
                    sinCoordenadas.classList.remove('d-none');
                }

            } catch (error) {

                console.error('Error al cargar el mapa GPS:', error);

                errorMapa.classList.remove('d-none');

            }

        });
    </script>

@endif


@endsection
