<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class ContratoController extends Controller
{
    // Mostrar contratos registrados
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $sql = "
            SELECT
                c.id_contrato,
                c.fecha_inicio,
                c.fecha_fin,
                c.creado_en,
                cl.id_cliente,
                CONCAT_WS(' ',
                    cl.nombre1,
                    cl.nombre2,
                    cl.apellido1,
                    cl.apellido2
                ) AS nombre_cliente,
                ec.nombre AS estado,
                SUM(
                    CASE WHEN cd.activo = TRUE THEN 1 ELSE 0 END
                ) AS cantidad_estudiantes,

                COALESCE(
                    SUM(
                        CASE
                            WHEN cd.activo = TRUE
                            THEN cd.precio_acordado * cd.cantidad_periodos
                            ELSE 0
                        END
                    ), 0
                ) AS total
            FROM contrato c
            INNER JOIN cliente cl
                ON c.id_cliente = cl.id_cliente
            INNER JOIN estado_contrato ec
                ON c.id_estado_contrato = ec.id_estado_contrato
            LEFT JOIN contrato_detalle cd
                ON c.id_contrato = cd.id_contrato
        ";

        $parametros = [];

        if ($buscar) {
            $sql .= "
                WHERE CONCAT_WS(' ',
                    cl.nombre1,
                    cl.nombre2,
                    cl.apellido1,
                    cl.apellido2
                ) LIKE ?
                OR CAST(c.id_contrato AS CHAR) LIKE ?
            ";

            $parametros = [
                "%{$buscar}%",
                "%{$buscar}%"
            ];
        }

        $sql .= "
            GROUP BY
                c.id_contrato,
                c.fecha_inicio,
                c.fecha_fin,
                c.creado_en,
                cl.id_cliente,
                cl.nombre1,
                cl.nombre2,
                cl.apellido1,
                cl.apellido2,
                ec.nombre
            ORDER BY c.id_contrato DESC
        ";

        $contratos = DB::select($sql, $parametros);

        return view('contratos.index', compact(
            'contratos',
            'buscar'
        ));
    }

    // Mostrar formulario de creación
    public function create()
    {
        $clientes = DB::select("
            SELECT
                id_cliente,
                CONCAT_WS(' ',
                    nombre1,
                    nombre2,
                    apellido1,
                    apellido2
                ) AS nombre_completo
            FROM cliente
            ORDER BY nombre1, apellido1
        ");

        return view('contratos.create', compact('clientes'));
    }

    // Guardar contrato
    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_cliente' => 'required|integer|exists:cliente,id_cliente',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ], [
            'id_cliente.required' => 'Debes seleccionar un cliente.',
            'fecha_fin.after_or_equal' => 'La fecha final no puede ser anterior a la inicial.',
        ]);

        DB::insert("
            INSERT INTO contrato (
                id_cliente,
                fecha_inicio,
                fecha_fin,
                id_estado_contrato
            )
            VALUES (?, ?, ?, ?)
        ", [
            $datos['id_cliente'],
            $datos['fecha_inicio'],
            $datos['fecha_fin'],
            1
        ]);

        $idContrato = DB::getPdo()->lastInsertId();

        return redirect()
            ->route('contratos.detalles', DB::getPdo()->lastInsertId())
            ->with('success', 'Contrato registrado correctamente.');
    }

    // Mostrar los detalles de un contrato
    public function detalles($id)
    {
        $contrato = DB::selectOne("
            SELECT
                c.id_contrato,
                c.id_cliente,
                c.fecha_inicio,
                c.fecha_fin,
                ec.nombre AS estado,
                CONCAT_WS(' ',
                    cl.nombre1,
                    cl.nombre2,
                    cl.apellido1,
                    cl.apellido2
                ) AS nombre_cliente
            FROM contrato c
            INNER JOIN cliente cl
                ON c.id_cliente = cl.id_cliente
            INNER JOIN estado_contrato ec
                ON c.id_estado_contrato = ec.id_estado_contrato
            WHERE c.id_contrato = ?
        ", [$id]);

        if (!$contrato) {
            abort(404);
        }

        $estudiantes = DB::select("
            SELECT
                id_estudiante,
                CONCAT_WS(' ',
                    nombre1,
                    nombre2,
                    apellido1,
                    apellido2
                ) AS nombre_completo
            FROM estudiante
            WHERE id_cliente = ?
            AND activo = 1
            ORDER BY nombre1, apellido1
        ", [$contrato->id_cliente]);

        $tarifas = DB::select("
            SELECT
                t.id_tarifa,
                t.precio,
                t.vigente_desde,
                t.vigente_hasta,
                r.nombre AS nombre_ruta,
                m.nombre AS nombre_modalidad
            FROM tarifa t
            INNER JOIN ruta r
                ON t.id_ruta = r.id_ruta
            INNER JOIN modalidad m
                ON t.id_modalidad = m.id_modalidad
            ORDER BY r.nombre, m.nombre, t.vigente_desde DESC
        ");

        $detalles = DB::select("
            SELECT
                cd.id_detalle,
                cd.id_estudiante,
                cd.id_tarifa,
                cd.activo,
                cd.precio_acordado,
                cd.cantidad_periodos,
                cd.fecha_inicio,
                cd.fecha_fin,
                
                CONCAT_WS(' ',
                    e.nombre1,
                    e.nombre2,
                    e.apellido1,
                    e.apellido2
                ) AS nombre_estudiante,
                r.nombre AS nombre_ruta,
                m.nombre AS nombre_modalidad,
                (cd.precio_acordado * cd.cantidad_periodos) AS subtotal
            FROM contrato_detalle cd
            INNER JOIN estudiante e
                ON cd.id_estudiante = e.id_estudiante
            INNER JOIN tarifa t
                ON cd.id_tarifa = t.id_tarifa
            INNER JOIN ruta r
                ON t.id_ruta = r.id_ruta
            INNER JOIN modalidad m
                ON t.id_modalidad = m.id_modalidad
            WHERE cd.id_contrato = ?
            ORDER BY cd.id_detalle DESC
        ", [$id]);

        $total = 0;

        foreach ($detalles as $detalle) {
            if ($detalle->activo) {
                $total += $detalle->subtotal;
            }
        }

        return view('contratos.detalles', compact(
            'contrato',
            'estudiantes',
            'tarifas',
            'detalles',
            'total'
        ));
    }


    // Agregar un estudiante al contrato
    public function agregarDetalle(Request $request, $id)
    {
        $datos = $request->validate([
            'id_estudiante' => 'required|integer|exists:estudiante,id_estudiante',
            'id_tarifa' => 'required|integer|exists:tarifa,id_tarifa',
            'cantidad_periodos' => 'required|numeric|gt:0',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $contrato = DB::selectOne("
            SELECT id_contrato, id_cliente, fecha_inicio, fecha_fin,
                id_estado_contrato
            FROM contrato
            WHERE id_contrato = ?
        ", [$id]);

        if (!$contrato) {
            abort(404);
        }

        if ($contrato->id_estado_contrato != 1) {
            return back()->with('error',
                'Solo puedes agregar estudiantes a contratos activos.');
        }

        // Verificar que el estudiante pertenezca al cliente del contrato
        $estudiante = DB::selectOne("
            SELECT id_estudiante
            FROM estudiante
            WHERE id_estudiante = ?
            AND id_cliente = ?
            AND activo = 1
        ", [
            $datos['id_estudiante'],
            $contrato->id_cliente
        ]);

        if (!$estudiante) {
            return back()->with('error',
                'El estudiante no pertenece a este cliente o está inactivo.');
        }

        // Verificar que las fechas estén dentro del contrato
        if (
            $datos['fecha_inicio'] < $contrato->fecha_inicio ||
            $datos['fecha_fin'] > $contrato->fecha_fin
        ) {
            return back()->with('error',
                'Las fechas del detalle deben estar dentro de las fechas del contrato.');
        }

        // Obtener y verificar la tarifa
        $tarifa = DB::selectOne("
            SELECT id_tarifa, precio, vigente_desde, vigente_hasta
            FROM tarifa
            WHERE id_tarifa = ?
        ", [$datos['id_tarifa']]);

        if (
            $tarifa->vigente_desde > $datos['fecha_inicio'] ||
            (
                $tarifa->vigente_hasta !== null &&
                $tarifa->vigente_hasta < $datos['fecha_fin']
            )
        ) {
            return back()->with('error',
                'La tarifa seleccionada no está vigente durante todo el período indicado.');
        }

        // Guardar el detalle con el precio vigente de la tarifa
        DB::insert("
            INSERT INTO contrato_detalle (
                id_contrato,
                id_estudiante,
                id_tarifa,
                precio_acordado,
                cantidad_periodos,
                fecha_inicio,
                fecha_fin
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ", [
            $id,
            $datos['id_estudiante'],
            $datos['id_tarifa'],
            $tarifa->precio,
            $datos['cantidad_periodos'],
            $datos['fecha_inicio'],
            $datos['fecha_fin']
        ]);

        return redirect()
            ->route('contratos.detalles', $id)
            ->with('success', 'Estudiante agregado al contrato correctamente.');
    }

// Mostrar formulario para editar un detalle
    public function editDetalle($idContrato, $idDetalle)
    {
        $contrato = DB::selectOne("
            SELECT id_contrato, fecha_inicio, fecha_fin,
                id_estado_contrato
            FROM contrato
            WHERE id_contrato = ?
        ", [$idContrato]);

        if (!$contrato) {
            abort(404);
        }

        $detalle = DB::selectOne("
            SELECT
                cd.*,
                CONCAT_WS(' ',
                    e.nombre1,
                    e.nombre2,
                    e.apellido1,
                    e.apellido2
                ) AS nombre_estudiante
            FROM contrato_detalle cd
            INNER JOIN estudiante e
                ON cd.id_estudiante = e.id_estudiante
            WHERE cd.id_detalle = ?
            AND cd.id_contrato = ?
        ", [$idDetalle, $idContrato]);

        if (!$detalle) {
            abort(404);
        }

        $tarifas = DB::select("
            SELECT
                t.id_tarifa,
                t.precio,
                t.vigente_desde,
                t.vigente_hasta,
                r.nombre AS nombre_ruta,
                m.nombre AS nombre_modalidad
            FROM tarifa t
            INNER JOIN ruta r ON t.id_ruta = r.id_ruta
            INNER JOIN modalidad m ON t.id_modalidad = m.id_modalidad
            ORDER BY r.nombre, m.nombre
        ");

        return view('contratos.detalles-edit', compact(
            'contrato',
            'detalle',
            'tarifas'
        ));
    }


    // Actualizar un detalle
    public function updateDetalle(Request $request, $idContrato, $idDetalle)
    {
        $datos = $request->validate([
            'id_tarifa' => 'required|integer|exists:tarifa,id_tarifa',
            'cantidad_periodos' => 'required|numeric|gt:0',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $contrato = DB::selectOne("
            SELECT id_contrato, fecha_inicio, fecha_fin,
                id_estado_contrato
            FROM contrato
            WHERE id_contrato = ?
        ", [$idContrato]);

        if (!$contrato) {
            abort(404);
        }

        if ($contrato->id_estado_contrato != 1) {
            return back()->with('error',
                'No puedes modificar detalles de un contrato que no está activo.');
        }

        $detalle = DB::selectOne("
            SELECT id_detalle
            FROM contrato_detalle
            WHERE id_detalle = ?
            AND id_contrato = ?
        ", [$idDetalle, $idContrato]);

        if (!$detalle) {
            abort(404);
        }

        if (
            $datos['fecha_inicio'] < $contrato->fecha_inicio ||
            $datos['fecha_fin'] > $contrato->fecha_fin
        ) {
            return back()->withInput()->with('error',
                'Las fechas del detalle deben estar dentro de las fechas del contrato.');
        }

        $tarifa = DB::selectOne("
            SELECT precio, vigente_desde, vigente_hasta
            FROM tarifa
            WHERE id_tarifa = ?
        ", [$datos['id_tarifa']]);

        if (
            $tarifa->vigente_desde > $datos['fecha_inicio'] ||
            (
                $tarifa->vigente_hasta !== null &&
                $tarifa->vigente_hasta < $datos['fecha_fin']
            )
        ) {
            return back()->withInput()->with('error',
                'La tarifa no está vigente durante todo el período indicado.');
        }

        DB::update("
            UPDATE contrato_detalle
            SET
                id_tarifa = ?,
                precio_acordado = ?,
                cantidad_periodos = ?,
                fecha_inicio = ?,
                fecha_fin = ?
            WHERE id_detalle = ?
            AND id_contrato = ?
        ", [
            $datos['id_tarifa'],
            $tarifa->precio,
            $datos['cantidad_periodos'],
            $datos['fecha_inicio'],
            $datos['fecha_fin'],
            $idDetalle,
            $idContrato
        ]);

        return redirect()
            ->route('contratos.detalles', $idContrato)
            ->with('success', 'Detalle actualizado correctamente.');
    }



    
// Dar de baja un estudiante del contrato
public function destroyDetalle($idContrato, $idDetalle)
{
    $detalle = DB::selectOne("
        SELECT id_detalle, activo
        FROM contrato_detalle
        WHERE id_detalle = ?
        AND id_contrato = ?
    ", [$idDetalle, $idContrato]);

    if (!$detalle) {
        abort(404);
    }

    if (!$detalle->activo) {
        return redirect()
            ->route('contratos.detalles', $idContrato)
            ->with('error', 'Este estudiante ya fue dado de baja del contrato.');
    }

    try {

        DB::transaction(function () use ($idDetalle) {

            // Cancelar las reservas activas que todavía tienen vigencia
            DB::update("
                UPDATE reserva r
                INNER JOIN estado_reserva er
                    ON r.id_estado_reserva = er.id_estado_reserva
                SET r.id_estado_reserva = (
                    SELECT id_estado_reserva
                    FROM estado_reserva
                    WHERE nombre = 'cancelada'
                    LIMIT 1
                )
                WHERE r.id_detalle = ?
                AND er.nombre = 'activa'
                AND r.fecha_fin >= CURDATE()
            ", [$idDetalle]);

            // Dar de baja el detalle sin eliminarlo
            DB::update("
                UPDATE contrato_detalle
                SET activo = FALSE
                WHERE id_detalle = ?
            ", [$idDetalle]);

        });

        return redirect()
            ->route('contratos.detalles', $idContrato)
            ->with('success',
                'Estudiante dado de baja correctamente. Se conservaron sus registros históricos.');

    } catch (QueryException $e) {

        return redirect()
            ->route('contratos.detalles', $idContrato)
            ->with('error',
                'No fue posible dar de baja al estudiante: ' . $e->getMessage());
    }
}

}
