<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservaController extends Controller
{
    // Mostrar reservas registradas
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $sql = "
            SELECT
                r.id_reserva,
                r.numero_asiento,
                r.fecha_inicio,
                r.fecha_fin,
                r.creada_en,
                er.nombre AS estado,
                CONCAT_WS(' ',
                    e.nombre1,
                    e.nombre2,
                    e.apellido1,
                    e.apellido2
                ) AS nombre_estudiante,
                ru.nombre AS nombre_ruta,
                b.placa,
                h.hora_salida,
                h.hora_llegada,
                d.nombre AS dia
            FROM reserva r
            INNER JOIN contrato_detalle cd
                ON r.id_detalle = cd.id_detalle
            INNER JOIN estudiante e
                ON cd.id_estudiante = e.id_estudiante
            INNER JOIN tarifa t
                ON cd.id_tarifa = t.id_tarifa
            INNER JOIN ruta ru
                ON t.id_ruta = ru.id_ruta
            INNER JOIN horario h
                ON r.id_horario = h.id_horario
            INNER JOIN bus b
                ON h.id_bus = b.id_bus
            INNER JOIN dia_semana d
                ON h.id_dia_semana = d.id_dia_semana
            INNER JOIN estado_reserva er
                ON r.id_estado_reserva = er.id_estado_reserva
        ";

        $parametros = [];

        if ($buscar) {
            $sql .= "
                WHERE CONCAT_WS(' ',
                    e.nombre1,
                    e.nombre2,
                    e.apellido1,
                    e.apellido2
                ) LIKE ?
                OR ru.nombre LIKE ?
                OR b.placa LIKE ?
                OR CAST(r.id_reserva AS CHAR) LIKE ?
            ";

            $parametros = [
                "%{$buscar}%",
                "%{$buscar}%",
                "%{$buscar}%",
                "%{$buscar}%"
            ];
        }

        $sql .= " ORDER BY r.id_reserva DESC";

        $reservas = DB::select($sql, $parametros);

        return view('reservas.index', compact('reservas', 'buscar'));
    }


    // Mostrar formulario para crear una reserva
    public function create()
    {
        // Detalles que pertenecen a contratos activos
        $detalles = DB::select("
            SELECT
                cd.id_detalle,
                cd.fecha_inicio,
                cd.fecha_fin,
                CONCAT(
                    'Contrato #', c.id_contrato,
                    ' - ',
                    e.nombre1, ' ',
                    e.apellido1,
                    ' - ',
                    ru.nombre
                ) AS descripcion
            FROM contrato_detalle cd
            INNER JOIN contrato c
                ON cd.id_contrato = c.id_contrato
            INNER JOIN estudiante e
                ON cd.id_estudiante = e.id_estudiante
            INNER JOIN tarifa t
                ON cd.id_tarifa = t.id_tarifa
            INNER JOIN ruta ru
                ON t.id_ruta = ru.id_ruta
            WHERE c.id_estado_contrato = 1
              AND e.activo = 1
            ORDER BY c.id_contrato DESC, e.nombre1
        ");

        // Horarios activos con información del bus y la ruta
        $horarios = DB::select("
            SELECT
                h.id_horario,
                h.id_ruta,
                h.hora_salida,
                h.hora_llegada,
                ru.nombre AS nombre_ruta,
                b.placa,
                b.numero_asientos,
                d.nombre AS dia
            FROM horario h
            INNER JOIN ruta ru
                ON h.id_ruta = ru.id_ruta
            INNER JOIN bus b
                ON h.id_bus = b.id_bus
            INNER JOIN dia_semana d
                ON h.id_dia_semana = d.id_dia_semana
            WHERE h.activo = 1
            ORDER BY d.id_dia_semana, ru.nombre, h.hora_salida
        ");

        return view('reservas.create', compact(
            'detalles',
            'horarios'
        ));
    }


    // Registrar una reserva
    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_detalle' => 'required|integer|exists:contrato_detalle,id_detalle',
            'id_horario' => 'required|integer|exists:horario,id_horario',
            'numero_asiento' => 'required|integer|min:1|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        // Buscar el detalle y comprobar que el contrato esté activo
        $detalle = DB::selectOne("
            SELECT
                cd.id_detalle,
                cd.fecha_inicio,
                cd.fecha_fin,
                cd.id_tarifa,
                c.id_estado_contrato,
                t.id_ruta
            FROM contrato_detalle cd
            INNER JOIN contrato c
                ON cd.id_contrato = c.id_contrato
            INNER JOIN tarifa t
                ON cd.id_tarifa = t.id_tarifa
            WHERE cd.id_detalle = ?
        ", [$datos['id_detalle']]);

        if (!$detalle || $detalle->id_estado_contrato != 1) {
            return back()->withInput()->with('error',
                'El detalle seleccionado no pertenece a un contrato activo.');
        }

        // Comprobar que las fechas estén dentro del detalle
        if (
            $datos['fecha_inicio'] < $detalle->fecha_inicio ||
            $datos['fecha_fin'] > $detalle->fecha_fin
        ) {
            return back()->withInput()->with('error',
                'Las fechas de la reserva deben estar dentro de la vigencia del detalle del contrato.');
        }

        // Consultar el horario y la capacidad del bus
        $horario = DB::selectOne("
            SELECT
                h.id_horario,
                h.id_ruta,
                h.activo,
                b.numero_asientos
            FROM horario h
            INNER JOIN bus b
                ON h.id_bus = b.id_bus
            WHERE h.id_horario = ?
        ", [$datos['id_horario']]);

        if (!$horario || !$horario->activo) {
            return back()->withInput()->with('error',
                'El horario seleccionado no está activo.');
        }

        // La ruta del horario debe coincidir con la tarifa
        if ($horario->id_ruta != $detalle->id_ruta) {
            return back()->withInput()->with('error',
                'El horario seleccionado no corresponde a la ruta contratada.');
        }

        // Comprobar que el asiento exista en el bus
        if ($datos['numero_asiento'] > $horario->numero_asientos) {
            return back()->withInput()->with('error',
                'El número de asiento supera la capacidad del bus.');
        }

        // Comprobar que el asiento no esté ocupado en fechas coincidentes
        $ocupacion = DB::selectOne("
            SELECT id_reserva
            FROM reserva
            WHERE id_horario = ?
              AND numero_asiento = ?
              AND id_estado_reserva = 1
              AND fecha_inicio <= ?
              AND fecha_fin >= ?
            LIMIT 1
        ", [
            $datos['id_horario'],
            $datos['numero_asiento'],
            $datos['fecha_fin'],
            $datos['fecha_inicio']
        ]);

        if ($ocupacion) {
            return back()->withInput()->with('error',
                'Ese asiento ya está reservado para ese horario durante las fechas indicadas.');
        }

        // Registrar reserva con estado activa
        DB::insert("
            INSERT INTO reserva (
                id_detalle,
                id_horario,
                numero_asiento,
                fecha_inicio,
                fecha_fin,
                id_estado_reserva
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ", [
            $datos['id_detalle'],
            $datos['id_horario'],
            $datos['numero_asiento'],
            $datos['fecha_inicio'],
            $datos['fecha_fin'],
            1
        ]);

        return redirect()
            ->route('reservas.index')
            ->with('success', 'Reserva registrada correctamente.');
    }

// Mostrar formulario de edición
public function edit($id)
{
    $reserva = DB::selectOne("
        SELECT
            r.*,
            c.id_estado_contrato,
            cd.fecha_inicio AS detalle_inicio,
            cd.fecha_fin AS detalle_fin
        FROM reserva r
        INNER JOIN contrato_detalle cd
            ON r.id_detalle = cd.id_detalle
        INNER JOIN contrato c
            ON cd.id_contrato = c.id_contrato
        WHERE r.id_reserva = ?
    ", [$id]);

    if (!$reserva) {
        abort(404);
    }

    if ($reserva->id_estado_reserva != 1 ||
        $reserva->id_estado_contrato != 1) {
        return redirect()->route('reservas.index')
            ->with('error', 'Solo puedes editar reservas activas de contratos activos.');
    }

    $detalles = DB::select("
        SELECT
            cd.id_detalle,
            cd.fecha_inicio,
            cd.fecha_fin,
            CONCAT(
                'Contrato #', c.id_contrato,
                ' - ',
                e.nombre1, ' ', e.apellido1,
                ' - ',
                ru.nombre
            ) AS descripcion
        FROM contrato_detalle cd
        INNER JOIN contrato c ON cd.id_contrato = c.id_contrato
        INNER JOIN estudiante e ON cd.id_estudiante = e.id_estudiante
        INNER JOIN tarifa t ON cd.id_tarifa = t.id_tarifa
        INNER JOIN ruta ru ON t.id_ruta = ru.id_ruta
        WHERE c.id_estado_contrato = 1
          AND e.activo = 1
        ORDER BY c.id_contrato DESC, e.nombre1
    ");

        $horarios = DB::select("
            SELECT
                h.id_horario,
                h.id_ruta,
                h.hora_salida,
                h.hora_llegada,
                ru.nombre AS nombre_ruta,
                b.placa,
                b.numero_asientos,
                d.nombre AS dia
            FROM horario h
            INNER JOIN ruta ru
                ON h.id_ruta = ru.id_ruta
            INNER JOIN bus b
                ON h.id_bus = b.id_bus
            INNER JOIN dia_semana d
                ON h.id_dia_semana = d.id_dia_semana
            WHERE h.activo = 1
            ORDER BY d.id_dia_semana, ru.nombre, h.hora_salida
        ");
    return view('reservas.edit', compact(
        'reserva',
        'detalles',
        'horarios'
    ));
}


    // Actualizar una reserva
    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'id_detalle' => 'required|integer|exists:contrato_detalle,id_detalle',
            'id_horario' => 'required|integer|exists:horario,id_horario',
            'numero_asiento' => 'required|integer|min:1|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $reserva = DB::selectOne("
            SELECT id_reserva, id_estado_reserva
            FROM reserva
            WHERE id_reserva = ?
        ", [$id]);

        if (!$reserva) {
            abort(404);
        }

        if ($reserva->id_estado_reserva != 1) {
            return back()->with('error', 'Solo puedes editar reservas activas.');
        }

        $detalle = DB::selectOne("
            SELECT
                cd.fecha_inicio,
                cd.fecha_fin,
                c.id_estado_contrato,
                t.id_ruta
            FROM contrato_detalle cd
            INNER JOIN contrato c ON cd.id_contrato = c.id_contrato
            INNER JOIN tarifa t ON cd.id_tarifa = t.id_tarifa
            WHERE cd.id_detalle = ?
        ", [$datos['id_detalle']]);

        if (!$detalle || $detalle->id_estado_contrato != 1) {
            return back()->withInput()->with('error',
                'El detalle seleccionado no pertenece a un contrato activo.');
        }

        if (
            $datos['fecha_inicio'] < $detalle->fecha_inicio ||
            $datos['fecha_fin'] > $detalle->fecha_fin
        ) {
            return back()->withInput()->with('error',
                'Las fechas de la reserva deben estar dentro de la vigencia del detalle.');
        }

        try {
            DB::transaction(function () use ($datos, $detalle, $id) {

                // Bloqueamos el horario para evitar dos asignaciones
                // simultáneas mientras se comprueba la disponibilidad.
                $horario = DB::selectOne("
                    SELECT
                        h.id_horario,
                        h.id_ruta,
                        h.activo,
                        b.numero_asientos
                    FROM horario h
                    INNER JOIN bus b ON h.id_bus = b.id_bus
                    WHERE h.id_horario = ?
                    FOR UPDATE
                ", [$datos['id_horario']]);

                if (!$horario || !$horario->activo) {
                    throw new \RuntimeException('El horario seleccionado no está activo.');
                }

                if ($horario->id_ruta != $detalle->id_ruta) {
                    throw new \RuntimeException('El horario no corresponde a la ruta contratada.');
                }

                if ($datos['numero_asiento'] > $horario->numero_asientos) {
                    throw new \RuntimeException('El asiento supera la capacidad del bus.');
                }

                $ocupacion = DB::selectOne("
                    SELECT id_reserva
                    FROM reserva
                    WHERE id_horario = ?
                    AND numero_asiento = ?
                    AND id_estado_reserva = 1
                    AND id_reserva <> ?
                    AND fecha_inicio <= ?
                    AND fecha_fin >= ?
                    LIMIT 1
                ", [
                    $datos['id_horario'],
                    $datos['numero_asiento'],
                    $id,
                    $datos['fecha_fin'],
                    $datos['fecha_inicio']
                ]);

                if ($ocupacion) {
                    throw new \RuntimeException(
                        'Ese asiento ya está reservado para ese horario durante las fechas indicadas.'
                    );
                }

                DB::update("
                    UPDATE reserva
                    SET
                        id_detalle = ?,
                        id_horario = ?,
                        numero_asiento = ?,
                        fecha_inicio = ?,
                        fecha_fin = ?
                    WHERE id_reserva = ?
                ", [
                    $datos['id_detalle'],
                    $datos['id_horario'],
                    $datos['numero_asiento'],
                    $datos['fecha_inicio'],
                    $datos['fecha_fin'],
                    $id
                ]);
            });

            return redirect()->route('reservas.index')
                ->with('success', 'Reserva actualizada correctamente.');

        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }


    // Cambiar estado de una reserva
    public function cambiarEstado($id, $estado)
    {
        $reserva = DB::selectOne("
            SELECT id_reserva, id_estado_reserva
            FROM reserva
            WHERE id_reserva = ?
        ", [$id]);

        if (!$reserva) {
            abort(404);
        }

        if ($reserva->id_estado_reserva != 1) {
            return redirect()->route('reservas.index')
                ->with('error', 'Esta reserva ya no está activa.');
        }

        if (!in_array((int) $estado, [2, 3], true)) {
            abort(400);
        }

        DB::update("
            UPDATE reserva
            SET id_estado_reserva = ?
            WHERE id_reserva = ?
            AND id_estado_reserva = 1
        ", [(int) $estado, $id]);

        $mensaje = $estado == 2
            ? 'Reserva finalizada correctamente.'
            : 'Reserva cancelada correctamente.';

        return redirect()->route('reservas.index')
            ->with('success', $mensaje);
    }

}
