<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    public function create()
    {
        return view('clientes.create');
    }
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre1' => 'required|string|max:60',
            'nombre2' => 'nullable|string|max:60',
            'apellido1' => 'required|string|max:60',
            'apellido2' => 'nullable|string|max:60',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:100|unique:cliente,correo',
            'direccion' => 'nullable|string|max:200',
        ]);

        DB::insert("
            INSERT INTO cliente (
                nombre1, nombre2, apellido1, apellido2,
                telefono, correo, direccion
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ", [
            $datos['nombre1'],
            $datos['nombre2'] ?? null,
            $datos['apellido1'],
            $datos['apellido2'] ?? null,
            $datos['telefono'] ?? null,
            $datos['correo'] ?? null,
            $datos['direccion'] ?? null,
        ]);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente registrado correctamente.');
    }
    // Mostrar todos los clientes
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $sql = "
            SELECT
                id_cliente,
                CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2) AS nombre_completo,
                telefono,
                correo,
                direccion
            FROM cliente
        ";

        $parametros = [];

        if ($buscar) {
            $sql .= "
                WHERE CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2)
                LIKE ?
                OR telefono LIKE ?
                OR correo LIKE ?
            ";

            $parametros = [
                "%{$buscar}%",
                "%{$buscar}%",
                "%{$buscar}%"
            ];
        }

        $sql .= " ORDER BY id_cliente DESC";

        $clientes = DB::select($sql, $parametros);

        return view('clientes.index', compact('clientes', 'buscar'));
    }

    public function edit($id)
    {
        $cliente = DB::selectOne(
            "SELECT * FROM cliente WHERE id_cliente = ?",
            [$id]
        );

        if (!$cliente) {
            abort(404);
        }

        return view('clientes.edit', compact('cliente'));
    }


    public function update(Request $request, $id)
    {
        $cliente = DB::selectOne(
            "SELECT id_cliente FROM cliente WHERE id_cliente = ?",
            [$id]
        );

        if (!$cliente) {
            abort(404);
        }

        $datos = $request->validate([
            'nombre1' => 'required|string|max:60',
            'nombre2' => 'nullable|string|max:60',
            'apellido1' => 'required|string|max:60',
            'apellido2' => 'nullable|string|max:60',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:100|unique:cliente,correo,' . $id . ',id_cliente',
            'direccion' => 'nullable|string|max:200',
        ]);

        DB::update("
            UPDATE cliente
            SET nombre1 = ?,
                nombre2 = ?,
                apellido1 = ?,
                apellido2 = ?,
                telefono = ?,
                correo = ?,
                direccion = ?
            WHERE id_cliente = ?
        ", [
            $datos['nombre1'],
            $datos['nombre2'] ?? null,
            $datos['apellido1'],
            $datos['apellido2'] ?? null,
            $datos['telefono'] ?? null,
            $datos['correo'] ?? null,
            $datos['direccion'] ?? null,
            $id
        ]);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }


    public function destroy($id)
    {
        $cliente = DB::selectOne(
            "SELECT id_cliente FROM cliente WHERE id_cliente = ?",
            [$id]
        );

        if (!$cliente) {
            abort(404);
        }

        try {
            DB::delete(
                "DELETE FROM cliente WHERE id_cliente = ?",
                [$id]
            );

            return redirect()
                ->route('clientes.index')
                ->with('success', 'Cliente eliminado correctamente.');

        } catch (\Illuminate\Database\QueryException $e) {

            return redirect()
                ->route('clientes.index')
                ->with('error', 'No se puede eliminar este cliente porque tiene estudiantes u otros registros asociados.');
        }
    }
        private function obtenerClienteSesion()
    {
        $sesion = session('usuario');

        $cliente = DB::selectOne("
            SELECT *
            FROM cliente
            WHERE id_usuario = ?
        ", [$sesion['id_usuario']]);

        if (!$cliente) {
            abort(403, 'No tienes un perfil de cliente asociado.');
        }

        return $cliente;
    }
        public function inicio()
    {
        $cliente = $this->obtenerClienteSesion();

        // Cantidad de estudiantes registrados.
        $estudiantes = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM estudiante
            WHERE id_cliente = ?
            AND activo = TRUE
        ", [$cliente->id_cliente]);

        // Cantidad de reservas activas.
        $reservas = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM reserva r
            INNER JOIN contrato_detalle cd
                ON cd.id_detalle = r.id_detalle
            INNER JOIN estado_reserva er
                ON er.id_estado_reserva = r.id_estado_reserva
            INNER JOIN contrato co
                ON co.id_contrato = cd.id_contrato
            WHERE co.id_cliente = ?
            AND er.nombre = 'activa'
        ", [$cliente->id_cliente]);

        return view('cliente.inicio', [
            'cliente' => $cliente,
            'cantidadEstudiantes' => $estudiantes->total,
            'cantidadReservas' => $reservas->total
        ]);
    }
public function misEstudiantes()
{
    $cliente = $this->obtenerClienteSesion();

    $estudiantes = DB::select("
        SELECT
            e.id_estudiante,
            CONCAT_WS(' ', e.nombre1, e.nombre2, e.apellido1, e.apellido2)
                AS nombre_completo,
            e.fecha_nacimiento,
            e.activo,
            es.nombre AS escuela,
            ge.nombre AS grado
        FROM estudiante e
        INNER JOIN escuela es
            ON es.id_escuela = e.id_escuela
        LEFT JOIN grado_escolar ge
            ON ge.id_grado_escolar = e.id_grado_escolar
        WHERE e.id_cliente = ?
        ORDER BY e.id_estudiante DESC
    ", [$cliente->id_cliente]);

    return view('cliente.estudiantes', compact('cliente', 'estudiantes'));
}

public function misReservas()
{
    $cliente = $this->obtenerClienteSesion();

    $reservas = DB::select("
        SELECT
            re.id_reserva,
            CONCAT_WS(' ',
                e.nombre1,
                e.nombre2,
                e.apellido1,
                e.apellido2
            ) AS estudiante,

            ru.nombre AS ruta,
            ds.nombre AS dia_semana,
            h.hora_salida,
            h.hora_llegada,
            b.placa,
            re.numero_asiento,
            re.fecha_inicio,
            re.fecha_fin,
            er.nombre AS estado

        FROM reserva re

        INNER JOIN estado_reserva er
            ON er.id_estado_reserva = re.id_estado_reserva

        INNER JOIN contrato_detalle cd
            ON cd.id_detalle = re.id_detalle

        INNER JOIN contrato co
            ON co.id_contrato = cd.id_contrato

        INNER JOIN estudiante e
            ON e.id_estudiante = cd.id_estudiante

        INNER JOIN horario h
            ON h.id_horario = re.id_horario

        INNER JOIN ruta ru
            ON ru.id_ruta = h.id_ruta

        INNER JOIN dia_semana ds
            ON ds.id_dia_semana = h.id_dia_semana

        INNER JOIN bus b
            ON b.id_bus = h.id_bus

        WHERE co.id_cliente = ?

        ORDER BY re.fecha_inicio DESC
    ", [$cliente->id_cliente]);

    return view('cliente.reservas', compact('cliente', 'reservas'));
}


public function misViajes()
{
    $cliente = $this->obtenerClienteSesion();

    $viajes = DB::select("
        SELECT
            v.id_viaje,
            v.fecha,
            ev.nombre AS estado_viaje,

            CONCAT_WS(' ',
                e.nombre1,
                e.nombre2,
                e.apellido1,
                e.apellido2
            ) AS estudiante,

            ru.nombre AS ruta,
            b.placa,
            h.hora_salida,
            h.hora_llegada,

            (
                SELECT tl.nombre
                FROM lectura_tarjeta lt
                INNER JOIN tarjeta t
                    ON t.id_tarjeta = lt.id_tarjeta
                INNER JOIN tipo_lectura tl
                    ON tl.id_tipo_lectura = lt.id_tipo_lectura
                WHERE t.id_estudiante = e.id_estudiante
                  AND lt.id_viaje = v.id_viaje
                ORDER BY lt.leido_en DESC, lt.id_lectura DESC
                LIMIT 1
            ) AS ultima_lectura,

            (
                SELECT lt.leido_en
                FROM lectura_tarjeta lt
                INNER JOIN tarjeta t
                    ON t.id_tarjeta = lt.id_tarjeta
                WHERE t.id_estudiante = e.id_estudiante
                  AND lt.id_viaje = v.id_viaje
                ORDER BY lt.leido_en DESC, lt.id_lectura DESC
                LIMIT 1
            ) AS fecha_lectura

        FROM viaje v

        INNER JOIN estado_viaje ev
            ON ev.id_estado_viaje = v.id_estado_viaje

        INNER JOIN horario h
            ON h.id_horario = v.id_horario

        INNER JOIN ruta ru
            ON ru.id_ruta = h.id_ruta

        INNER JOIN bus b
            ON b.id_bus = h.id_bus

        INNER JOIN reserva re
            ON re.id_horario = h.id_horario
           AND v.fecha BETWEEN re.fecha_inicio AND re.fecha_fin

        INNER JOIN estado_reserva er
            ON er.id_estado_reserva = re.id_estado_reserva
           AND er.nombre = 'activa'

        INNER JOIN contrato_detalle cd
            ON cd.id_detalle = re.id_detalle

        INNER JOIN contrato co
            ON co.id_contrato = cd.id_contrato

        INNER JOIN estudiante e
            ON e.id_estudiante = cd.id_estudiante

        WHERE co.id_cliente = ?

        ORDER BY v.fecha DESC, h.hora_salida DESC
    ", [$cliente->id_cliente]);

    $ubicacionesGps = DB::select("
    SELECT DISTINCT
        gps.id_bus,
        gps.placa,
        gps.latitud,
        gps.longitud,
        gps.velocidad_kmh,
        gps.registrado_en
    FROM v_ultima_ubicacion_bus gps
    INNER JOIN horario h
        ON h.id_bus = gps.id_bus
    INNER JOIN viaje v
        ON v.id_horario = h.id_horario
       AND v.fecha = CURDATE()
    INNER JOIN estado_viaje ev
        ON ev.id_estado_viaje = v.id_estado_viaje
    INNER JOIN reserva re
        ON re.id_horario = h.id_horario
    INNER JOIN estado_reserva er
        ON er.id_estado_reserva = re.id_estado_reserva
    INNER JOIN contrato_detalle cd
        ON cd.id_detalle = re.id_detalle
    INNER JOIN contrato co
        ON co.id_contrato = cd.id_contrato
    WHERE co.id_cliente = ?
      AND ev.nombre = 'en_curso'
      AND er.nombre = 'activa'
      AND CURDATE() BETWEEN re.fecha_inicio AND re.fecha_fin
", [$cliente->id_cliente]);

    return view('cliente.viajes', compact(
        'cliente',
        'viajes',
        'ubicacionesGps'
    ));
}

public function perfil()
{
    $cliente = $this->obtenerClienteSesion();

    return view('cliente.perfil', compact('cliente'));
}


public function misContratos()
{
    $cliente = $this->obtenerClienteSesion();

    $contratos = DB::select("
        SELECT
            co.id_contrato,
            co.fecha_inicio,
            co.fecha_fin,
            ec.nombre AS estado,

            COUNT(
                CASE WHEN cd.activo = TRUE
                THEN cd.id_detalle END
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

        FROM contrato co

        INNER JOIN estado_contrato ec
            ON ec.id_estado_contrato = co.id_estado_contrato

        LEFT JOIN contrato_detalle cd
            ON cd.id_contrato = co.id_contrato

        WHERE co.id_cliente = ?

        GROUP BY
            co.id_contrato,
            co.fecha_inicio,
            co.fecha_fin,
            ec.nombre

        ORDER BY co.id_contrato DESC
    ", [$cliente->id_cliente]);

    return view('cliente.contratos', compact(
        'cliente',
        'contratos'
    ));
}


public function explorarRutas()
{
    $cliente = $this->obtenerClienteSesion();

    // Escuelas para el filtro
    $escuelas = DB::select("
        SELECT id_escuela, nombre
        FROM escuela
        ORDER BY nombre ASC
    ");

    // Fecha seleccionada; por defecto, hoy
    $fecha = request('fecha') ?: date('Y-m-d');

    request()->validate([
        'fecha' => ['nullable', 'date'],
        'escuela' => ['nullable', 'integer'],
        'buscar' => ['nullable', 'string', 'max:150']
    ]);

    $escuela = request('escuela');
    $buscar = trim(request('buscar', ''));

    $consulta = "
        SELECT
            r.id_ruta,
            EXISTS (
                SELECT 1
                FROM contrato_detalle cd
                INNER JOIN contrato co
                    ON co.id_contrato = cd.id_contrato
                INNER JOIN estado_contrato ec
                    ON ec.id_estado_contrato = co.id_estado_contrato
                INNER JOIN tarifa t
                    ON t.id_tarifa = cd.id_tarifa
                WHERE co.id_cliente = ?
                AND ec.nombre = 'activo'
                AND cd.activo = TRUE
                AND t.id_ruta = r.id_ruta
                AND cd.fecha_inicio <= ?
                AND cd.fecha_fin >= ?
            ) AS tiene_contrato,
            r.nombre AS ruta,
            r.punto_origen,
            r.punto_destino,
            es.nombre AS escuela,

            h.id_horario,
            ds.nombre AS dia_semana,
            h.hora_salida,
            h.hora_llegada,

            b.placa,
            b.numero_asientos AS capacidad,

            CONCAT_WS(' ',
                c.nombre1,
                c.nombre2,
                c.apellido1,
                c.apellido2
            ) AS conductor,

            (
                SELECT f.ruta_archivo
                FROM foto f
                WHERE f.id_conductor = c.id_conductor
                  AND f.activa = TRUE
                ORDER BY f.es_principal DESC, f.subida_en DESC
                LIMIT 1
            ) AS foto_conductor,

            (
                SELECT f.ruta_archivo
                FROM foto f
                WHERE f.id_bus = b.id_bus
                  AND f.activa = TRUE
                ORDER BY f.es_principal DESC, f.subida_en DESC
                LIMIT 1
            ) AS foto_bus,

            COUNT(DISTINCT
                CASE
                    WHEN er.id_estado_reserva IS NOT NULL
                    THEN re.numero_asiento
                END
            ) AS asientos_ocupados,

            GREATEST(
                b.numero_asientos -
                COUNT(DISTINCT
                    CASE
                        WHEN er.id_estado_reserva IS NOT NULL
                        THEN re.numero_asiento
                    END
                ),
                0
            ) AS asientos_disponibles

        FROM ruta r

        LEFT JOIN escuela es
            ON es.id_escuela = r.id_escuela

        INNER JOIN horario h
            ON h.id_ruta = r.id_ruta

        INNER JOIN dia_semana ds
            ON ds.id_dia_semana = h.id_dia_semana

        INNER JOIN bus b
            ON b.id_bus = h.id_bus

        INNER JOIN conductor c
            ON c.id_conductor = h.id_conductor

        LEFT JOIN reserva re
            ON re.id_horario = h.id_horario
            AND re.fecha_inicio <= ?
            AND re.fecha_fin >= ?

        LEFT JOIN estado_reserva er
            ON er.id_estado_reserva = re.id_estado_reserva
            AND er.nombre = 'activa'

        WHERE h.activo = TRUE
          AND b.id_estado_bus = 1
          AND c.activo = TRUE
          AND h.id_dia_semana = WEEKDAY(?) + 1
    ";

    $parametros = [
        $cliente->id_cliente,
        $fecha,
        $fecha,
        $fecha,
        $fecha,
        $fecha
    ];

    // Filtrar por escuela
    if (!empty($escuela)) {
        $consulta .= " AND es.id_escuela = ?";
        $parametros[] = $escuela;
    }

    // Buscar por nombre, origen o destino
    if ($buscar !== '') {
        $consulta .= "
            AND (
                r.nombre LIKE ?
                OR r.punto_origen LIKE ?
                OR r.punto_destino LIKE ?
            )
        ";

        $texto = '%' . $buscar . '%';

        $parametros[] = $texto;
        $parametros[] = $texto;
        $parametros[] = $texto;
    }

    $consulta .= "
        GROUP BY
            r.id_ruta,
            r.nombre,
            r.punto_origen,
            r.punto_destino,
            es.nombre,
            h.id_horario,
            ds.nombre,
            h.hora_salida,
            h.hora_llegada,
            b.placa,
            b.numero_asientos,
            c.id_conductor,
            c.nombre1,
            c.nombre2,
            c.apellido1,
            c.apellido2

        ORDER BY es.nombre, r.nombre, h.hora_salida
    ";

    $rutas = DB::select($consulta, $parametros);
    $serviciosContratados = DB::select("
        SELECT
            cd.id_detalle,
            cd.id_estudiante,
            cd.fecha_inicio,
            cd.fecha_fin,
            r.id_ruta,
            CONCAT_WS(' ',
                e.nombre1,
                e.nombre2,
                e.apellido1,
                e.apellido2
            ) AS estudiante,
            r.nombre AS ruta
        FROM contrato_detalle cd
        INNER JOIN contrato co
            ON co.id_contrato = cd.id_contrato
        INNER JOIN estado_contrato ec
            ON ec.id_estado_contrato = co.id_estado_contrato
        INNER JOIN estudiante e
            ON e.id_estudiante = cd.id_estudiante
        INNER JOIN tarifa t
            ON t.id_tarifa = cd.id_tarifa
        INNER JOIN ruta r
            ON r.id_ruta = t.id_ruta
        WHERE co.id_cliente = ?
        AND ec.nombre = 'activo'
        AND cd.activo = TRUE
        AND e.activo = TRUE
        AND cd.fecha_inicio <= ?
        AND cd.fecha_fin >= ?
        ORDER BY e.nombre1, e.apellido1
    ", [
        $cliente->id_cliente,
        $fecha,
        $fecha
    ]);
return view('cliente.rutas', compact(
    'cliente',
    'escuelas',
    'rutas',
    'escuela',
    'buscar',
    'fecha',
    'serviciosContratados'
));
}

public function verContrato($id)
{
    $cliente = $this->obtenerClienteSesion();

    // Verificar que el contrato pertenezca al cliente.
    $contrato = DB::selectOne("
        SELECT
            co.id_contrato,
            co.fecha_inicio,
            co.fecha_fin,
            ec.nombre AS estado
        FROM contrato co
        INNER JOIN estado_contrato ec
            ON ec.id_estado_contrato = co.id_estado_contrato
        WHERE co.id_contrato = ?
          AND co.id_cliente = ?
    ", [$id, $cliente->id_cliente]);

    if (!$contrato) {
        abort(404);
    }

    // Consultar los servicios asociados al contrato.
    $detalles = DB::select("
        SELECT
            cd.id_detalle,
            cd.id_estudiante,
            cd.fecha_inicio,
            cd.fecha_fin,
            cd.precio_acordado,
            cd.cantidad_periodos,
            cd.activo,

            CONCAT_WS(' ',
                e.nombre1,
                e.nombre2,
                e.apellido1,
                e.apellido2
            ) AS estudiante,

            r.nombre AS ruta,
            r.punto_origen,
            r.punto_destino,

            m.nombre AS modalidad,

            COALESCE(
                cd.precio_acordado * cd.cantidad_periodos,
                0
            ) AS total

        FROM contrato_detalle cd

        INNER JOIN estudiante e
            ON e.id_estudiante = cd.id_estudiante

        INNER JOIN tarifa t
            ON t.id_tarifa = cd.id_tarifa

        INNER JOIN ruta r
            ON r.id_ruta = t.id_ruta

        INNER JOIN modalidad m
            ON m.id_modalidad = t.id_modalidad

        WHERE cd.id_contrato = ?

        ORDER BY cd.id_detalle DESC
    ", [$id]);

    return view('cliente.contrato_detalle', compact(
        'cliente',
        'contrato',
        'detalles'
    ));
}

public function crearDetalle($id)
{
    $cliente = $this->obtenerClienteSesion();

    // Verificar que el contrato pertenezca al cliente y esté activo.
    $contrato = DB::selectOne("
        SELECT
            co.id_contrato,
            co.fecha_inicio,
            co.fecha_fin,
            ec.nombre AS estado
        FROM contrato co
        INNER JOIN estado_contrato ec
            ON ec.id_estado_contrato = co.id_estado_contrato
        WHERE co.id_contrato = ?
          AND co.id_cliente = ?
          AND ec.nombre = 'activo'
    ", [$id, $cliente->id_cliente]);

    if (!$contrato) {
        abort(404, 'Contrato no encontrado o no está activo.');
    }

    // Obtener los estudiantes activos del cliente.
    $estudiantes = DB::select("
        SELECT
            id_estudiante,
            CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2) AS nombre
        FROM estudiante
        WHERE id_cliente = ?
          AND activo = TRUE
        ORDER BY nombre1, apellido1
    ", [$cliente->id_cliente]);

    // Obtener las tarifas y sus rutas.
    $tarifas = DB::select("
        SELECT
            t.id_tarifa,
            t.precio,
            t.vigente_desde,
            t.vigente_hasta,
            r.nombre AS ruta,
            m.nombre AS modalidad
        FROM tarifa t
        INNER JOIN ruta r
            ON r.id_ruta = t.id_ruta
        INNER JOIN modalidad m
            ON m.id_modalidad = t.id_modalidad
        WHERE t.vigente_desde <= ?
          AND (t.vigente_hasta IS NULL OR t.vigente_hasta >= ?)
        ORDER BY r.nombre, m.nombre
    ", [$contrato->fecha_fin, $contrato->fecha_inicio]);

    return view('cliente.agregar_estudiante_contrato', compact(
        'cliente',
        'contrato',
        'estudiantes',
        'tarifas'
    ));
}


public function guardarDetalle(Request $request, $id)
{
    $cliente = $this->obtenerClienteSesion();

    $datos = $request->validate([
        'id_estudiante' => 'required|integer|min:1',
        'id_tarifa' => 'required|integer|min:1',
        'cantidad_periodos' => 'required|integer|min:1',
        'fecha_inicio' => 'required|date',
        'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
    ]);

    try {
        DB::transaction(function () use ($id, $cliente, $datos) {

            // Verificar el contrato del cliente.
            $contrato = DB::selectOne("
                SELECT
                    co.id_contrato,
                    co.fecha_inicio,
                    co.fecha_fin
                FROM contrato co
                INNER JOIN estado_contrato ec
                    ON ec.id_estado_contrato = co.id_estado_contrato
                WHERE co.id_contrato = ?
                  AND co.id_cliente = ?
                  AND ec.nombre = 'activo'
                FOR UPDATE
            ", [$id, $cliente->id_cliente]);

            if (!$contrato) {
                throw new \Exception('El contrato no existe o no está activo.');
            }

            // Verificar que el estudiante pertenezca al cliente.
            $estudiante = DB::selectOne("
                SELECT id_estudiante
                FROM estudiante
                WHERE id_estudiante = ?
                  AND id_cliente = ?
                  AND activo = TRUE
            ", [$datos['id_estudiante'], $cliente->id_cliente]);

            if (!$estudiante) {
                throw new \Exception('El estudiante seleccionado no es válido.');
            }

            // Obtener la tarifa seleccionada.
            $tarifa = DB::selectOne("
                SELECT
                    id_tarifa,
                    precio,
                    vigente_desde,
                    vigente_hasta
                FROM tarifa
                WHERE id_tarifa = ?
            ", [$datos['id_tarifa']]);

            if (!$tarifa) {
                throw new \Exception('La tarifa seleccionada no existe.');
            }

            // Validar fechas dentro del contrato.
            if (
                $datos['fecha_inicio'] < $contrato->fecha_inicio ||
                $datos['fecha_fin'] > $contrato->fecha_fin
            ) {
                throw new \Exception(
                    'Las fechas del servicio deben estar dentro de las fechas del contrato.'
                );
            }

            // Validar vigencia de la tarifa.
            if (
                $datos['fecha_inicio'] < $tarifa->vigente_desde ||
                (
                    $tarifa->vigente_hasta !== null &&
                    $datos['fecha_fin'] > $tarifa->vigente_hasta
                )
            ) {
                throw new \Exception(
                    'La tarifa no está vigente durante todo el período seleccionado.'
                );
            }

            // Registrar el servicio contratado.
            DB::insert("
                INSERT INTO contrato_detalle (
                    id_contrato,
                    id_estudiante,
                    id_tarifa,
                    precio_acordado,
                    cantidad_periodos,
                    fecha_inicio,
                    fecha_fin,
                    activo
                ) VALUES (?, ?, ?, ?, ?, ?, ?, TRUE)
            ", [
                $id,
                $datos['id_estudiante'],
                $datos['id_tarifa'],
                $tarifa->precio,
                $datos['cantidad_periodos'],
                $datos['fecha_inicio'],
                $datos['fecha_fin']
            ]);
        });

        return redirect()
            ->route('cliente.contratos.ver', $id)
            ->with('success', 'El estudiante se agregó correctamente al contrato.');

    } catch (\Throwable $e) {
        return back()
            ->withInput()
            ->with('error', $e->getMessage());
    }
}

public function reservarRuta(Request $request)
{
    $cliente = $this->obtenerClienteSesion();

    $datos = $request->validate([
        'id_detalle' => 'required|integer|min:1',
        'id_horario' => 'required|integer|min:1',
    ]);

    try {
        DB::transaction(function () use ($datos, $cliente) {

            // Bloquear el horario mientras se asigna el asiento.
            $horario = DB::selectOne("
                SELECT
                    h.id_horario,
                    h.id_ruta,
                    h.id_bus,
                    b.numero_asientos
                FROM horario h
                INNER JOIN bus b ON b.id_bus = h.id_bus
                WHERE h.id_horario = ?
                  AND h.activo = TRUE
                FOR UPDATE
            ", [$datos['id_horario']]);

            if (!$horario) {
                throw new \Exception('El horario no está disponible.');
            }

            // Comprobar que el detalle pertenece al cliente
            // y que su tarifa corresponde a la ruta.
            $detalle = DB::selectOne("
                SELECT
                    cd.id_detalle,
                    cd.id_estudiante,
                    cd.fecha_inicio,
                    cd.fecha_fin
                FROM contrato_detalle cd
                INNER JOIN contrato co
                    ON co.id_contrato = cd.id_contrato
                INNER JOIN estado_contrato ec
                    ON ec.id_estado_contrato = co.id_estado_contrato
                INNER JOIN estudiante e
                    ON e.id_estudiante = cd.id_estudiante
                INNER JOIN tarifa t
                    ON t.id_tarifa = cd.id_tarifa
                WHERE cd.id_detalle = ?
                  AND co.id_cliente = ?
                  AND ec.nombre = 'activo'
                  AND cd.activo = TRUE
                  AND e.activo = TRUE
                  AND t.id_ruta = ?
                FOR UPDATE
            ", [
                $datos['id_detalle'],
                $cliente->id_cliente,
                $horario->id_ruta
            ]);

            if (!$detalle) {
                throw new \Exception(
                    'El estudiante no tiene un servicio activo contratado para esta ruta.'
                );
            }

            // Buscar el estado activa.
            $estado = DB::selectOne("
                SELECT id_estado_reserva
                FROM estado_reserva
                WHERE nombre = 'activa'
            ");

            if (!$estado) {
                throw new \Exception('No se encontró el estado de reserva activa.');
            }

            // Obtener los asientos ocupados durante TODO el período.
            $ocupados = DB::select("
                SELECT DISTINCT r.numero_asiento
                FROM reserva r
                INNER JOIN estado_reserva er
                    ON er.id_estado_reserva = r.id_estado_reserva
                WHERE r.id_horario = ?
                  AND er.nombre = 'activa'
                  AND r.fecha_inicio <= ?
                  AND r.fecha_fin >= ?
            ", [
                $horario->id_horario,
                $detalle->fecha_fin,
                $detalle->fecha_inicio
            ]);

            $asientosOcupados = array_map(
                fn($fila) => (int) $fila->numero_asiento,
                $ocupados
            );

            // Buscar el primer asiento libre.
            $asiento = null;

            for ($i = 1; $i <= $horario->numero_asientos; $i++) {
                if (!in_array($i, $asientosOcupados, true)) {
                    $asiento = $i;
                    break;
                }
            }

            if ($asiento === null) {
                throw new \Exception('No hay asientos disponibles para este período.');
            }

            // Crear la reserva.
            DB::insert("
                INSERT INTO reserva (
                    id_detalle,
                    id_horario,
                    numero_asiento,
                    fecha_inicio,
                    fecha_fin,
                    id_estado_reserva
                ) VALUES (?, ?, ?, ?, ?, ?)
            ", [
                $detalle->id_detalle,
                $horario->id_horario,
                $asiento,
                $detalle->fecha_inicio,
                $detalle->fecha_fin,
                $estado->id_estado_reserva
            ]);
        });

        return redirect()
            ->route('cliente.rutas')
            ->with('success', '¡Reserva realizada correctamente!');

    } catch (\Throwable $e) {
        return back()
            ->withInput()
            ->with('error', $e->getMessage());
    }
}





}

