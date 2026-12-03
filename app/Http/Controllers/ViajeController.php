<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class ViajeController extends Controller
{
    // Mostrar formulario para crear un viaje
    public function create()
    {
        $horarios = DB::select("
            SELECT
                h.id_horario,
                h.hora_salida,
                h.hora_llegada,
                d.nombre AS dia,
                r.nombre AS ruta,
                b.placa
            FROM horario h
            INNER JOIN dia_semana d
                ON h.id_dia_semana = d.id_dia_semana
            INNER JOIN ruta r
                ON h.id_ruta = r.id_ruta
            INNER JOIN bus b
                ON h.id_bus = b.id_bus
            WHERE h.activo = 1
            ORDER BY d.id_dia_semana, h.hora_salida
        ");

        return view('viajes.create', compact('horarios'));
    }

    // Guardar un nuevo viaje
    public function store(Request $request)
    {
        $request->validate([
            'id_horario' => 'required|exists:horario,id_horario',
            'fecha' => 'required|date',
        ]);

        $horario = DB::selectOne("
            SELECT id_dia_semana, activo
            FROM horario
            WHERE id_horario = ?
        ", [$request->id_horario]);

        if (!$horario || !$horario->activo) {
            return back()->withInput()
                ->with('error', 'El horario seleccionado no está activo.');
        }

        // Comprobar que la fecha coincida con el día del horario
        $diaFecha = (int) date('N', strtotime($request->fecha));

        if ($diaFecha !== (int) $horario->id_dia_semana) {
            return back()->withInput()
                ->with('error', 'La fecha seleccionada no corresponde al día del horario.');
        }

        // Comprobar que no exista otro viaje para ese horario y fecha
        $existe = DB::selectOne("
            SELECT id_viaje
            FROM viaje
            WHERE id_horario = ? AND fecha = ?
        ", [$request->id_horario, $request->fecha]);

        if ($existe) {
            return back()->withInput()
                ->with('error', 'Ya existe un viaje para ese horario y fecha.');
        }

        DB::insert("
            INSERT INTO viaje (
                id_horario,
                fecha,
                id_estado_viaje
            ) VALUES (?, ?, 1)
        ", [
            $request->id_horario,
            $request->fecha
        ]);

        return redirect()->route('rutas.index')
            ->with('success', 'Viaje creado correctamente.');
    }

    // Mostrar formulario para editar un viaje
    public function edit($id)
    {
        $viaje = DB::selectOne("
            SELECT *
            FROM viaje
            WHERE id_viaje = ?
        ", [$id]);

        if (!$viaje) {
            return redirect()->route('rutas.index')
                ->with('error', 'El viaje no existe.');
        }

        $horarios = DB::select("
            SELECT
                h.id_horario,
                h.hora_salida,
                h.hora_llegada,
                d.nombre AS dia,
                r.nombre AS ruta,
                b.placa
            FROM horario h
            INNER JOIN dia_semana d
                ON h.id_dia_semana = d.id_dia_semana
            INNER JOIN ruta r
                ON h.id_ruta = r.id_ruta
            INNER JOIN bus b
                ON h.id_bus = b.id_bus
            WHERE h.activo = 1 OR h.id_horario = ?
            ORDER BY d.id_dia_semana, h.hora_salida
        ", [$viaje->id_horario]);

        $estados = DB::select("
            SELECT id_estado_viaje, nombre
            FROM estado_viaje
            ORDER BY id_estado_viaje
        ");

        return view('viajes.edit', compact('viaje', 'horarios', 'estados'));
    }

    // Actualizar un viaje
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_horario' => 'required|exists:horario,id_horario',
            'fecha' => 'required|date',
            'id_estado_viaje' => 'required|exists:estado_viaje,id_estado_viaje',
            'inicio_real' => 'nullable|date',
            'fin_real' => 'nullable|date|after_or_equal:inicio_real',
        ]);

        $viaje = DB::selectOne("
            SELECT id_viaje
            FROM viaje
            WHERE id_viaje = ?
        ", [$id]);

        if (!$viaje) {
            return redirect()->route('rutas.index')
                ->with('error', 'El viaje no existe.');
        }

        $horario = DB::selectOne("
            SELECT id_dia_semana, activo
            FROM horario
            WHERE id_horario = ?
        ", [$request->id_horario]);

        if (!$horario || (!$horario->activo &&
            (int) $request->id_horario !== (int) DB::selectOne(
                "SELECT id_horario FROM viaje WHERE id_viaje = ?", [$id]
            )->id_horario)) {
            return back()->withInput()
                ->with('error', 'El horario seleccionado no está activo.');
        }

        $diaFecha = (int) date('N', strtotime($request->fecha));

        if ($diaFecha !== (int) $horario->id_dia_semana) {
            return back()->withInput()
                ->with('error', 'La fecha seleccionada no corresponde al día del horario.');
        }

        $duplicado = DB::selectOne("
            SELECT id_viaje
            FROM viaje
            WHERE id_horario = ?
              AND fecha = ?
              AND id_viaje <> ?
        ", [
            $request->id_horario,
            $request->fecha,
            $id
        ]);

        if ($duplicado) {
            return back()->withInput()
                ->with('error', 'Ya existe otro viaje para ese horario y fecha.');
        }

        DB::update("
            UPDATE viaje
            SET
                id_horario = ?,
                fecha = ?,
                id_estado_viaje = ?,
                inicio_real = ?,
                fin_real = ?
            WHERE id_viaje = ?
        ", [
            $request->id_horario,
            $request->fecha,
            $request->id_estado_viaje,
            $request->inicio_real ?: null,
            $request->fin_real ?: null,
            $id
        ]);

        return redirect()->route('rutas.index')
            ->with('success', 'Viaje actualizado correctamente.');
    }

    public function pasajeros($id)
    {
    // Información general del viaje

    // Si quien consulta es un conductor, verificar que el viaje le pertenece
    $sesion = session('usuario');

    if ($sesion['rol'] === 'conductor') {
        $conductor = DB::selectOne("
            SELECT id_conductor
            FROM conductor
            WHERE id_usuario = ?
        ", [$sesion['id_usuario']]);

        if (!$conductor) {
            abort(403, 'No tienes un conductor asociado.');
        }

        $viajeAsignado = DB::selectOne("
            SELECT v.id_viaje
            FROM viaje v
            INNER JOIN horario h
                ON h.id_horario = v.id_horario
            WHERE v.id_viaje = ?
              AND h.id_conductor = ?
        ", [$id, $conductor->id_conductor]);

        if (!$viajeAsignado) {
            abort(403, 'No tienes permiso para consultar este viaje.');
        }
    }

        $viaje = DB::selectOne("
            SELECT
                v.id_viaje,
                v.fecha,
                r.nombre AS ruta,
                h.hora_salida,
                h.hora_llegada,
                b.placa
            FROM viaje v
            INNER JOIN horario h ON h.id_horario = v.id_horario
            INNER JOIN ruta r ON r.id_ruta = h.id_ruta
            INNER JOIN bus b ON b.id_bus = h.id_bus
            WHERE v.id_viaje = ?
        ", [$id]);

        abort_if(!$viaje, 404);

        // Lista de pasajeros y sus lecturas RFID
        $pasajeros = DB::select("


            SELECT
                e.id_estudiante,
                CONCAT_WS(' ',
                    e.nombre1,
                    e.nombre2,
                    e.apellido1,
                    e.apellido2
                ) AS estudiante,
                rsv.id_reserva,
                rsv.numero_asiento,

                (
                    SELECT t.codigo_uid
                    FROM tarjeta t
                    WHERE t.id_estudiante = e.id_estudiante
                    AND t.id_estado_tarjeta = 1
                    ORDER BY t.emitida_en DESC, t.id_tarjeta DESC
                    LIMIT 1
                ) AS codigo_uid,

                (
                    SELECT lt.leido_en
                    FROM lectura_tarjeta lt
                    INNER JOIN tarjeta t
                        ON t.id_tarjeta = lt.id_tarjeta
                    WHERE lt.id_viaje = v.id_viaje
                    AND t.id_estudiante = e.id_estudiante
                    AND t.id_estado_tarjeta = 1
                    AND lt.id_tipo_lectura = 1
                    ORDER BY lt.leido_en DESC, lt.id_lectura DESC
                    LIMIT 1
                ) AS hora_subida,

                (
                    SELECT lt.leido_en
                    FROM lectura_tarjeta lt
                    INNER JOIN tarjeta t
                        ON t.id_tarjeta = lt.id_tarjeta
                    WHERE lt.id_viaje = v.id_viaje
                    AND t.id_estudiante = e.id_estudiante
                    AND t.id_estado_tarjeta = 1
                    AND lt.id_tipo_lectura = 2
                    ORDER BY lt.leido_en DESC, lt.id_lectura DESC
                    LIMIT 1
                ) AS hora_bajada

            FROM viaje v
            INNER JOIN reserva rsv
                ON rsv.id_horario = v.id_horario
                AND v.fecha BETWEEN rsv.fecha_inicio AND rsv.fecha_fin
                AND rsv.id_estado_reserva = 1

            INNER JOIN contrato_detalle cd
                ON cd.id_detalle = rsv.id_detalle

            INNER JOIN estudiante e
                ON e.id_estudiante = cd.id_estudiante
                AND e.activo = 1

            WHERE v.id_viaje = ?
            ORDER BY rsv.numero_asiento ASC

        ", [$id]);

            // Resumen de asistencia
        $totalPasajeros = count($pasajeros);

        $abordaron = count(array_filter($pasajeros, function ($p) {
            return !empty($p->hora_subida);
        }));

        $pendientes = $totalPasajeros - $abordaron;

        $bajaron = count(array_filter($pasajeros, function ($p) {
            return !empty($p->hora_bajada);
        }));

        return view('viajes.pasajeros', compact(
            'viaje',
            'pasajeros',
            'totalPasajeros',
            'abordaron',
            'pendientes',
            'bajaron'
));



    }

public function registrarLectura(Request $request, $id)
{
    $sesion = session('usuario');

    // 1. Verificar que el conductor tenga permiso sobre el viaje.
    if (($sesion['rol'] ?? null) === 'conductor') {

        $conductor = DB::selectOne("
            SELECT id_conductor
            FROM conductor
            WHERE id_usuario = ?
        ", [$sesion['id_usuario']]);

        if (!$conductor) {
            abort(403, 'No tienes un conductor asociado.');
        }

        $viajeAsignado = DB::selectOne("
            SELECT v.id_viaje
            FROM viaje v
            INNER JOIN horario h ON h.id_horario = v.id_horario
            WHERE v.id_viaje = ?
              AND h.id_conductor = ?
        ", [$id, $conductor->id_conductor]);

        if (!$viajeAsignado) {
            abort(403, 'No tienes permiso para registrar lecturas en este viaje.');
        }
    }

    // 2. Validar los datos recibidos.
    $datos = $request->validate([
        'codigo_uid' => 'required|string|max:40',
        'id_tipo_lectura' => 'required|integer|exists:tipo_lectura,id_tipo_lectura',
    ]);

    $uid = trim($datos['codigo_uid']);

    try {

        $resultado = DB::transaction(function () use ($id, $datos, $uid) {

            // 3. Verificar que el viaje exista y no esté finalizado o cancelado.
            $viaje = DB::selectOne("
                SELECT
                    v.id_viaje,
                    ev.nombre AS estado
                FROM viaje v
                INNER JOIN estado_viaje ev
                    ON ev.id_estado_viaje = v.id_estado_viaje
                WHERE v.id_viaje = ?
                FOR UPDATE
            ", [$id]);

            if (!$viaje) {
                return 'El viaje no existe.';
            }

            if (!in_array($viaje->estado, ['programado', 'en_curso'])) {
                return 'No se pueden registrar lecturas en un viaje finalizado o cancelado.';
            }

            // 4. Identificar si la lectura es subida o bajada.
            $tipo = DB::selectOne("
                SELECT nombre
                FROM tipo_lectura
                WHERE id_tipo_lectura = ?
            ", [$datos['id_tipo_lectura']]);

            if (!$tipo || !in_array($tipo->nombre, ['subida', 'bajada'])) {
                return 'El tipo de lectura seleccionado no es válido.';
            }

            // 5. Buscar la tarjeta y comprobar que tenga una reserva vigente.
            $tarjeta = DB::selectOne("
                SELECT
                    t.id_tarjeta,
                    e.id_estudiante
                FROM tarjeta t
                INNER JOIN estudiante e
                    ON e.id_estudiante = t.id_estudiante
                INNER JOIN contrato_detalle cd
                    ON cd.id_estudiante = e.id_estudiante
                INNER JOIN contrato co
                    ON co.id_contrato = cd.id_contrato
                INNER JOIN estado_contrato ec
                    ON ec.id_estado_contrato = co.id_estado_contrato
                INNER JOIN reserva rsv
                    ON rsv.id_detalle = cd.id_detalle
                INNER JOIN estado_reserva er
                    ON er.id_estado_reserva = rsv.id_estado_reserva
                INNER JOIN viaje v
                    ON v.id_viaje = ?
                    AND v.id_horario = rsv.id_horario
                    AND v.fecha BETWEEN rsv.fecha_inicio AND rsv.fecha_fin
                WHERE t.codigo_uid = ?
                  AND t.id_estado_tarjeta = 1
                  AND e.activo = TRUE
                  AND cd.activo = TRUE
                  AND ec.nombre = 'activo'
                  AND er.nombre = 'activa'
                LIMIT 1
                FOR UPDATE
            ", [$id, $uid]);

            if (!$tarjeta) {
                return 'La tarjeta no está activa o el estudiante no tiene una reserva vigente para este viaje.';
            }

            // 6. Comprobar si el estudiante ya tiene registrada esta lectura.
            $lecturaExistente = DB::selectOne("
                SELECT lt.id_lectura
                FROM lectura_tarjeta lt
                INNER JOIN tarjeta t
                    ON t.id_tarjeta = lt.id_tarjeta
                WHERE lt.id_viaje = ?
                  AND t.id_estudiante = ?
                  AND lt.id_tipo_lectura = ?
                LIMIT 1
            ", [
                $id,
                $tarjeta->id_estudiante,
                $datos['id_tipo_lectura']
            ]);

            if ($lecturaExistente) {
                return "Este estudiante ya tiene registrada la lectura de {$tipo->nombre}.";
            }

            // 7. Una bajada requiere una subida previa.
            if ($tipo->nombre === 'bajada') {

                $subida = DB::selectOne("
                    SELECT lt.id_lectura
                    FROM lectura_tarjeta lt
                    INNER JOIN tarjeta t
                        ON t.id_tarjeta = lt.id_tarjeta
                    WHERE lt.id_viaje = ?
                      AND t.id_estudiante = ?
                      AND lt.id_tipo_lectura = (
                          SELECT id_tipo_lectura
                          FROM tipo_lectura
                          WHERE nombre = 'subida'
                      )
                    LIMIT 1
                ", [$id, $tarjeta->id_estudiante]);

                if (!$subida) {
                    return 'No se puede registrar la bajada: el estudiante todavía no ha registrado su subida al bus.';
                }
            }

            // 8. Guardar la lectura RFID.
            DB::insert("
                INSERT INTO lectura_tarjeta (
                    id_viaje,
                    id_tarjeta,
                    id_tipo_lectura
                )
                VALUES (?, ?, ?)
            ", [
                $id,
                $tarjeta->id_tarjeta,
                $datos['id_tipo_lectura']
            ]);

            return null;
        });

        if ($resultado !== null) {
            return back()->withInput()->with('error', $resultado);
        }

        $tipo = DB::selectOne("
            SELECT nombre
            FROM tipo_lectura
            WHERE id_tipo_lectura = ?
        ", [$datos['id_tipo_lectura']]);

        return redirect()
            ->route(
                ($sesion['rol'] ?? null) === 'conductor'
                    ? 'conductor.viajes.pasajeros'
                    : 'viajes.pasajeros',
                $id
            )
            ->with('success', "Lectura de {$tipo->nombre} registrada correctamente.");

    } catch (QueryException $e) {

        // Protección adicional ante una lectura duplicada.
        if (($e->errorInfo[1] ?? null) == 1062) {
            return back()->withInput()
                ->with('error', 'Esta lectura ya se encuentra registrada.');
        }

        report($e);

        return back()->withInput()
            ->with('error', 'Ocurrió un problema al registrar la lectura. Intenta nuevamente.');
    }
}

// Mostrar los viajes del conductor que inició sesión
public function misViajes()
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

    $viajes = DB::select("
        SELECT
            v.id_viaje,
            v.fecha,
            v.inicio_real,
            v.fin_real,
            ev.nombre AS estado,
            r.nombre AS ruta,
            r.punto_origen,
            r.punto_destino,
            h.hora_salida,
            h.hora_llegada,
            b.placa
        FROM viaje v
        INNER JOIN horario h
            ON h.id_horario = v.id_horario
        INNER JOIN ruta r
            ON r.id_ruta = h.id_ruta
        INNER JOIN bus b
            ON b.id_bus = h.id_bus
        INNER JOIN estado_viaje ev
            ON ev.id_estado_viaje = v.id_estado_viaje
        WHERE h.id_conductor = ?
        ORDER BY v.fecha DESC, h.hora_salida DESC
    ", [$conductor->id_conductor]);

    return view('conductor.viajes', compact('viajes'));
}

// Mostrar los pasajeros de un viaje al conductor
public function misPasajeros($id)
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

    // Verificar que el viaje esté asignado a este conductor
    $viaje = DB::selectOne("
        SELECT
            v.id_viaje,
            v.fecha,
            r.nombre AS ruta,
            h.hora_salida,
            h.hora_llegada,
            b.placa
        FROM viaje v
        INNER JOIN horario h ON h.id_horario = v.id_horario
        INNER JOIN ruta r ON r.id_ruta = h.id_ruta
        INNER JOIN bus b ON b.id_bus = h.id_bus
        WHERE v.id_viaje = ?
          AND h.id_conductor = ?
    ", [$id, $conductor->id_conductor]);

    abort_if(!$viaje, 403, 'No tienes permiso para consultar este viaje.');

    // Lista de pasajeros y sus lecturas RFID
    $pasajeros = DB::select("
        SELECT
            e.id_estudiante,
            CONCAT_WS(' ',
                e.nombre1,
                e.nombre2,
                e.apellido1,
                e.apellido2
            ) AS estudiante,
            rsv.id_reserva,
            rsv.numero_asiento,

            (
                SELECT t.codigo_uid
                FROM tarjeta t
                WHERE t.id_estudiante = e.id_estudiante
                  AND t.id_estado_tarjeta = 1
                ORDER BY t.emitida_en DESC, t.id_tarjeta DESC
                LIMIT 1
            ) AS codigo_uid,

            (
                SELECT lt.leido_en
                FROM lectura_tarjeta lt
                INNER JOIN tarjeta t ON t.id_tarjeta = lt.id_tarjeta
                WHERE lt.id_viaje = v.id_viaje
                  AND t.id_estudiante = e.id_estudiante
                  AND t.id_estado_tarjeta = 1
                  AND lt.id_tipo_lectura = 1
                ORDER BY lt.leido_en DESC, lt.id_lectura DESC
                LIMIT 1
            ) AS hora_subida,

            (
                SELECT lt.leido_en
                FROM lectura_tarjeta lt
                INNER JOIN tarjeta t ON t.id_tarjeta = lt.id_tarjeta
                WHERE lt.id_viaje = v.id_viaje
                  AND t.id_estudiante = e.id_estudiante
                  AND t.id_estado_tarjeta = 1
                  AND lt.id_tipo_lectura = 2
                ORDER BY lt.leido_en DESC, lt.id_lectura DESC
                LIMIT 1
            ) AS hora_bajada

        FROM viaje v
        INNER JOIN reserva rsv
            ON rsv.id_horario = v.id_horario
            AND v.fecha BETWEEN rsv.fecha_inicio AND rsv.fecha_fin
            AND rsv.id_estado_reserva = 1
        INNER JOIN contrato_detalle cd
            ON cd.id_detalle = rsv.id_detalle
        INNER JOIN estudiante e
            ON e.id_estudiante = cd.id_estudiante
            AND e.activo = 1
        WHERE v.id_viaje = ?
        ORDER BY rsv.numero_asiento ASC
    ", [$id]);

    // Resumen de asistencia
    $totalPasajeros = count($pasajeros);

    $abordaron = count(array_filter($pasajeros, function ($p) {
        return !empty($p->hora_subida);
    }));

    $pendientes = $totalPasajeros - $abordaron;

    $bajaron = count(array_filter($pasajeros, function ($p) {
        return !empty($p->hora_bajada);
    }));

    return view('conductor.pasajeros', compact(
        'viaje',
        'pasajeros',
        'totalPasajeros',
        'abordaron',
        'pendientes',
        'bajaron'
    ));
}
public function cambiarEstado(Request $request, $id)
{
    $sesion = session('usuario');

    $conductor = DB::selectOne("
        SELECT id_conductor
        FROM conductor
        WHERE id_usuario = ?
    ", [$sesion['id_usuario']]);

    if (!$conductor) {
        abort(403);
    }

    // Verificar que el viaje pertenezca al conductor.
    $viaje = DB::selectOne("
        SELECT
            v.id_viaje,
            ev.nombre AS estado
        FROM viaje v
        INNER JOIN horario h ON h.id_horario = v.id_horario
        INNER JOIN estado_viaje ev
            ON ev.id_estado_viaje = v.id_estado_viaje
        WHERE v.id_viaje = ?
          AND h.id_conductor = ?
    ", [$id, $conductor->id_conductor]);

    if (!$viaje) {
        abort(404);
    }

    // Determinar el siguiente estado permitido.
    if ($viaje->estado === 'programado') {
        $nuevoEstado = 'en_curso';
    } elseif ($viaje->estado === 'en_curso') {
        $nuevoEstado = 'finalizado';
    } else {
        return back()->with('error', 'Este viaje ya no puede cambiar de estado.');
    }

    DB::update("
        UPDATE viaje
        SET id_estado_viaje = (
            SELECT id_estado_viaje
            FROM estado_viaje
            WHERE nombre = ?
        ),
        inicio_real = CASE
            WHEN ? = 'en_curso' THEN NOW()
            ELSE inicio_real
        END,
        fin_real = CASE
            WHEN ? = 'finalizado' THEN NOW()
            ELSE fin_real
        END
        WHERE id_viaje = ?
    ", [$nuevoEstado, $nuevoEstado, $nuevoEstado, $id]);

    return back()->with('success', 'El estado del viaje se actualizó correctamente.');
}


}
