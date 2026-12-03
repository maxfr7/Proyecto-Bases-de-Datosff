<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class ConductorController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $sql = "
            SELECT
                id_conductor,
                CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2)
                    AS nombre_completo,
                telefono,
                numero_licencia,
                vencimiento_licencia,
                activo
            FROM conductor
        ";

        $parametros = [];

        if ($buscar) {
            $sql .= "
                WHERE CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2)
                    LIKE ?
                OR numero_licencia LIKE ?
                OR telefono LIKE ?
            ";

            $parametros = [
                "%{$buscar}%",
                "%{$buscar}%",
                "%{$buscar}%"
            ];
        }

        $sql .= " ORDER BY id_conductor DESC";

        $conductores = DB::select($sql, $parametros);

        return view('trabajadores.index', compact(
            'conductores',
            'buscar',
            'tripulantes'

        ));
    }

    public function create()
    {
        $tiposLicencia = DB::select("
            SELECT id_tipo_licencia, nombre
            FROM tipo_licencia
            ORDER BY nombre
        ");

        return view('conductores.create', compact('tiposLicencia'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre1' => 'required|string|max:60',
            'nombre2' => 'nullable|string|max:60',
            'apellido1' => 'required|string|max:60',
            'apellido2' => 'nullable|string|max:60',
            'telefono' => 'nullable|string|max:20',
            'numero_licencia' => 'required|string|max:30|unique:conductor,numero_licencia',
            'id_tipo_licencia' => 'required|exists:tipo_licencia,id_tipo_licencia',
            'vencimiento_licencia' => 'required|date',
        ]);

        DB::insert("
            INSERT INTO conductor (
                nombre1,
                nombre2,
                apellido1,
                apellido2,
                telefono,
                numero_licencia,
                id_tipo_licencia,
                vencimiento_licencia,
                activo
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $datos['nombre1'],
            $datos['nombre2'],
            $datos['apellido1'],
            $datos['apellido2'],
            $datos['telefono'],
            $datos['numero_licencia'],
            $datos['id_tipo_licencia'],
            $datos['vencimiento_licencia'],
            1
        ]);

        return redirect()
            ->route('conductores.index')
            ->with('success', 'Conductor registrado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $conductor = DB::selectOne("
            SELECT *
            FROM conductor
            WHERE id_conductor = ?
        ", [$id]);

        if (!$conductor) {
            abort(404);
        }

        $tiposLicencia = DB::select("
            SELECT id_tipo_licencia, nombre
            FROM tipo_licencia
            ORDER BY nombre
        ");

        return view('conductores.edit', compact(
            'conductor',
            'tiposLicencia'
        ));
    }

    // Actualizar conductor
    public function update(Request $request, $id)
    {
        $conductor = DB::selectOne("
            SELECT id_conductor
            FROM conductor
            WHERE id_conductor = ?
        ", [$id]);

        if (!$conductor) {
            abort(404);
        }

        $datos = $request->validate([
            'nombre1' => 'required|string|max:60',
            'nombre2' => 'nullable|string|max:60',
            'apellido1' => 'required|string|max:60',
            'apellido2' => 'nullable|string|max:60',
            'telefono' => 'nullable|string|max:20',
            'numero_licencia' => 'required|string|max:30|unique:conductor,numero_licencia,' . $id . ',id_conductor',
            'id_tipo_licencia' => 'required|exists:tipo_licencia,id_tipo_licencia',
            'vencimiento_licencia' => 'required|date',
        ]);

        DB::update("
            UPDATE conductor
            SET
                nombre1 = ?,
                nombre2 = ?,
                apellido1 = ?,
                apellido2 = ?,
                telefono = ?,
                numero_licencia = ?,
                id_tipo_licencia = ?,
                vencimiento_licencia = ?
            WHERE id_conductor = ?
        ", [
            $datos['nombre1'],
            $datos['nombre2'],
            $datos['apellido1'],
            $datos['apellido2'],
            $datos['telefono'],
            $datos['numero_licencia'],
            $datos['id_tipo_licencia'],
            $datos['vencimiento_licencia'],
            $id
        ]);

        return redirect()
            ->route('conductores.index')
            ->with('success', 'Conductor actualizado correctamente.');
    }

    public function destroy($id)
    {
        $conductor = DB::selectOne("
            SELECT id_conductor
            FROM conductor
            WHERE id_conductor = ?
        ", [$id]);

        if (!$conductor) {
            abort(404);
        }

        try {
            DB::delete("
                DELETE FROM conductor
                WHERE id_conductor = ?
            ", [$id]);

            return redirect()
                ->route('conductores.index')
                ->with('success', 'Conductor eliminado correctamente.');

        } catch (QueryException $e) {
            return redirect()
                ->route('conductores.index')
                ->with('error', 'No se puede eliminar este conductor porque tiene registros relacionados.');
        }
}
public function inicio()
{
    $sesion = session('usuario');

    // Buscar el conductor asociado al usuario que inició sesión.
$conductor = DB::selectOne("
    SELECT
        id_conductor,
        nombre1,
        nombre2,
        apellido1,
        apellido2,
        activo,
        vencimiento_licencia
    FROM conductor
    WHERE id_usuario = ?
", [$sesion['id_usuario']]);

    if (!$conductor) {
        abort(403, 'No tienes un conductor asociado a este usuario.');
    }

    $idConductor = $conductor->id_conductor;
    $diaHoy = now()->dayOfWeekIso;
    // Total de viajes programados para hoy.
    $resultadoProgramados = DB::selectOne("
        SELECT COUNT(*) AS total
        FROM viaje v
        INNER JOIN horario h ON h.id_horario = v.id_horario
        INNER JOIN estado_viaje ev
            ON ev.id_estado_viaje = v.id_estado_viaje
        WHERE h.id_conductor = ?
        AND v.fecha = CURDATE()
        AND ev.nombre = 'programado'
    ", [$idConductor]);

    $viajesProgramados = $resultadoProgramados->total;


    // Total de viajes finalizados para hoy.
    $resultadoFinalizados = DB::selectOne("
        SELECT COUNT(*) AS total
        FROM viaje v
        INNER JOIN horario h ON h.id_horario = v.id_horario
        INNER JOIN estado_viaje ev
            ON ev.id_estado_viaje = v.id_estado_viaje
        WHERE h.id_conductor = ?
        AND v.fecha = CURDATE()
        AND ev.nombre = 'finalizado'
    ", [$idConductor]);

    $viajesFinalizados = $resultadoFinalizados->total;


    // Cantidad de próximos viajes desde hoy.
    $resultadoProximos = DB::selectOne("
        SELECT COUNT(*) AS total
        FROM viaje v
        INNER JOIN horario h ON h.id_horario = v.id_horario
        INNER JOIN estado_viaje ev
            ON ev.id_estado_viaje = v.id_estado_viaje
        WHERE h.id_conductor = ?
        AND v.fecha >= CURDATE()
        AND ev.nombre IN ('programado', 'en_curso')
        AND (
            v.fecha > CURDATE()
            OR h.hora_salida >= CURTIME()
            OR ev.nombre = 'en_curso'
        )
    ", [$idConductor]);

    $proximosViajes = $resultadoProximos->total;


    // Lista de los siguientes cinco viajes.
    $listaProximosViajes = DB::select("
        SELECT
            v.id_viaje,
            v.fecha,
            h.hora_salida,
            h.hora_llegada,
            ru.nombre AS ruta,
            ru.punto_origen,
            ru.punto_destino,
            b.placa,
            ev.nombre AS estado
        FROM viaje v
        INNER JOIN horario h ON h.id_horario = v.id_horario
        INNER JOIN ruta ru ON ru.id_ruta = h.id_ruta
        INNER JOIN bus b ON b.id_bus = h.id_bus
        INNER JOIN estado_viaje ev
            ON ev.id_estado_viaje = v.id_estado_viaje
        WHERE h.id_conductor = ?
        AND v.fecha >= CURDATE()
        AND ev.nombre IN ('programado', 'en_curso')
        AND (
            v.fecha > CURDATE()
            OR h.hora_salida >= CURTIME()
            OR ev.nombre = 'en_curso'
        )
        ORDER BY v.fecha ASC, h.hora_salida ASC
        LIMIT 5
    ", [$idConductor]);

        // Estado del conductor.
    if (!$conductor->activo) {
        $estadoConductor = 'Inactivo';
    } elseif ($conductor->vencimiento_licencia < now()->toDateString()) {
        $estadoConductor = 'Licencia vencida';
    } else {
        $estadoConductor = 'Disponible';
    }

    // Cantidad de viajes registrados para hoy.
    $resultadoViajes = DB::selectOne("
        SELECT COUNT(*) AS total
        FROM viaje v
        INNER JOIN horario h ON h.id_horario = v.id_horario
        WHERE h.id_conductor = ?
          AND v.fecha = CURDATE()
    ", [$idConductor]);

    $cantidadViajesHoy = $resultadoViajes->total;

    $resumenViajesHoy = $cantidadViajesHoy == 1
        ? '1 viaje registrado'
        : $cantidadViajesHoy . ' viajes registrados';

    // Cantidad de pasajeros con reserva activa para hoy.
    $resultadoPasajeros = DB::selectOne("
        SELECT COUNT(DISTINCT cd.id_estudiante) AS total
        FROM horario h
        INNER JOIN reserva r ON r.id_horario = h.id_horario
        INNER JOIN estado_reserva er
            ON er.id_estado_reserva = r.id_estado_reserva
        INNER JOIN contrato_detalle cd ON cd.id_detalle = r.id_detalle
        WHERE h.id_conductor = ?
          AND h.id_dia_semana = ?
          AND h.activo = TRUE
          AND er.nombre = 'activa'
          AND CURDATE() BETWEEN r.fecha_inicio AND r.fecha_fin
    ", [$idConductor, $diaHoy]);

    $cantidadPasajeros = $resultadoPasajeros->total;

    // Horas programadas para hoy.
    $resultadoHoras = DB::selectOne("
        SELECT COALESCE(
            SUM(TIME_TO_SEC(TIMEDIFF(h.hora_llegada, h.hora_salida))) / 3600,
            0
        ) AS total
        FROM horario h
        WHERE h.id_conductor = ?
          AND h.id_dia_semana = ?
          AND h.activo = TRUE
    ", [$idConductor, $diaHoy]);

    $horasProgramadas = number_format(
        (float) $resultadoHoras->total,
        1
    ) . ' h';

    // Hora de finalización del último horario de hoy.
    $resultadoFinalizacion = DB::selectOne("
        SELECT MAX(hora_llegada) AS hora
        FROM horario
        WHERE id_conductor = ?
          AND id_dia_semana = ?
          AND activo = TRUE
    ", [$idConductor, $diaHoy]);

    $horaFinalizacion = $resultadoFinalizacion->hora
        ? date('h:i A', strtotime($resultadoFinalizacion->hora))
        : 'Sin información';

    // Próximo viaje registrado para hoy.
    $proximoViaje = DB::selectOne("
        SELECT
            v.id_viaje,
            ru.nombre,
            ev.nombre AS estado,
            h.hora_salida,
            h.hora_llegada,
            TIMEDIFF(h.hora_llegada, h.hora_salida) AS duracion,
            ru.punto_origen AS punto_salida,
            ru.punto_origen AS direccion_salida,
            ru.punto_destino AS destino,
            ru.punto_destino AS direccion_destino,
            (
                SELECT COUNT(DISTINCT cd.id_estudiante)
                FROM reserva r
                INNER JOIN estado_reserva er
                    ON er.id_estado_reserva = r.id_estado_reserva
                INNER JOIN contrato_detalle cd
                    ON cd.id_detalle = r.id_detalle
                WHERE r.id_horario = h.id_horario
                  AND er.nombre = 'activa'
                  AND CURDATE() BETWEEN r.fecha_inicio AND r.fecha_fin
            ) AS cantidad_pasajeros
        FROM viaje v
        INNER JOIN horario h ON h.id_horario = v.id_horario
        INNER JOIN ruta ru ON ru.id_ruta = h.id_ruta
        INNER JOIN estado_viaje ev
            ON ev.id_estado_viaje = v.id_estado_viaje
        WHERE h.id_conductor = ?
          AND v.fecha = CURDATE()
          AND h.activo = TRUE
          AND h.hora_salida >= CURTIME()
          AND ev.nombre <> 'cancelado'
        ORDER BY h.hora_salida ASC
        LIMIT 1
    ", [$idConductor]);

    // Horarios asignados para el día actual.
    $horariosHoy = collect(DB::select("
        SELECT
            h.id_horario,
            h.hora_salida,
            h.hora_llegada,
            ru.nombre,
            ru.punto_origen,
            ru.punto_destino,
            b.placa
        FROM horario h
        INNER JOIN ruta ru ON ru.id_ruta = h.id_ruta
        INNER JOIN bus b ON b.id_bus = h.id_bus
        WHERE h.id_conductor = ?
          AND h.id_dia_semana = ?
          AND h.activo = TRUE
        ORDER BY h.hora_salida ASC
    ", [$idConductor, $diaHoy]))->map(function ($horario) {

        $ahora = now()->format('H:i:s');

        $horario->hora = date(
            'h:i',
            strtotime($horario->hora_salida)
        );

        $horario->periodo = date(
            'A',
            strtotime($horario->hora_salida)
        );

        $horario->completado =
            $ahora > $horario->hora_llegada;

        $horario->actual = (
            $ahora >= $horario->hora_salida &&
            $ahora <= $horario->hora_llegada
        );

        $horario->descripcion =
            $horario->punto_origen . ' → ' .
            $horario->punto_destino . ' · Bus ' .
            $horario->placa;

        return $horario;
    });

return view('conductor.inicio', compact(
    'estadoConductor',
    'cantidadViajesHoy',
    'resumenViajesHoy',
    'cantidadPasajeros',
    'horasProgramadas',
    'horaFinalizacion',
    'proximoViaje',
    'horariosHoy',
    'viajesProgramados',
    'viajesFinalizados',
    'proximosViajes',
    'listaProximosViajes'
));
}

// Mostrar los horarios asignados al conductor
public function misHorarios()
{
    $sesion = session('usuario');

    $conductor = DB::selectOne("
        SELECT id_conductor
        FROM conductor
        WHERE id_usuario = ?
    ", [$sesion['id_usuario']]);

    if (!$conductor) {
        abort(403, 'No tienes un conductor asociado.');
    }

    $horarios = DB::select("
        SELECT
            h.id_horario,
            d.nombre AS dia,
            r.nombre AS ruta,
            r.punto_origen,
            r.punto_destino,
            h.hora_salida,
            h.hora_llegada,
            b.placa,
            h.activo
        FROM horario h
        INNER JOIN dia_semana d
            ON d.id_dia_semana = h.id_dia_semana
        INNER JOIN ruta r
            ON r.id_ruta = h.id_ruta
        INNER JOIN bus b
            ON b.id_bus = h.id_bus
        WHERE h.id_conductor = ?
        ORDER BY d.id_dia_semana, h.hora_salida
    ", [$conductor->id_conductor]);

    return view('conductor.horarios', compact('horarios'));
}




}
