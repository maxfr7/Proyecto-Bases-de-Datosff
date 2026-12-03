<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstudianteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $sql = "
            SELECT
                e.id_estudiante,
                CONCAT_WS(' ',
                    e.nombre1,
                    e.nombre2,
                    e.apellido1,
                    e.apellido2
                ) AS nombre_estudiante,

                e.fecha_nacimiento,
                e.activo,

                CONCAT_WS(' ',
                    c.nombre1,
                    c.nombre2,
                    c.apellido1,
                    c.apellido2
                ) AS nombre_cliente,

                es.nombre AS nombre_escuela,
                g.nombre AS nombre_grado

            FROM estudiante e

            INNER JOIN cliente c
                ON e.id_cliente = c.id_cliente

            INNER JOIN escuela es
                ON e.id_escuela = es.id_escuela

            LEFT JOIN grado_escolar g
                ON e.id_grado_escolar = g.id_grado_escolar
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
            ";

            $parametros[] = "%{$buscar}%";
        }

        $sql .= " ORDER BY e.id_estudiante DESC";

        $estudiantes = DB::select($sql, $parametros);

        return view('estudiantes.index', compact(
            'estudiantes',
            'buscar'
        ));
    }
    public function create()
    {
        // Obtener clientes para el formulario
        $clientes = DB::select("
            SELECT id_cliente,
            CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2) AS nombre
            FROM cliente
            ORDER BY nombre1
        ");

        // Obtener escuelas
        $escuelas = DB::select("
            SELECT id_escuela, nombre
            FROM escuela
            ORDER BY nombre
        ");

        // Obtener grados escolares
        $grados = DB::select("
            SELECT id_grado_escolar, nombre
            FROM grado_escolar
            ORDER BY id_grado_escolar
        ");

        return view('estudiantes.create', compact(
            'clientes',
            'escuelas',
            'grados'
        ));
    }


    public function store(Request $request)
    {
        // Validar los datos recibidos
        $datos = $request->validate([
            'id_cliente' => 'required|integer|exists:cliente,id_cliente',
            'id_escuela' => 'required|integer|exists:escuela,id_escuela',
            'id_grado_escolar' => 'nullable|integer|exists:grado_escolar,id_grado_escolar',

            'nombre1' => 'required|string|max:60',
            'nombre2' => 'nullable|string|max:60',
            'apellido1' => 'required|string|max:60',
            'apellido2' => 'nullable|string|max:60',

            'fecha_nacimiento' => 'nullable|date',
        ]);

        // Insertar directamente en MySQL
        DB::insert("
            INSERT INTO estudiante (
                id_cliente,
                id_escuela,
                id_grado_escolar,
                nombre1,
                nombre2,
                apellido1,
                apellido2,
                fecha_nacimiento,
                activo
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $datos['id_cliente'],
            $datos['id_escuela'],
            $datos['id_grado_escolar'] ?? null,
            $datos['nombre1'],
            $datos['nombre2'] ?? null,
            $datos['apellido1'],
            $datos['apellido2'] ?? null,
            $datos['fecha_nacimiento'] ?? null,
            1
        ]);

        return redirect()
            ->route('estudiantes.index')
            ->with('success', 'Estudiante registrado correctamente.');
    }

public function edit($id)
{
    // Buscar estudiante
    $estudiante = DB::selectOne("
        SELECT *
        FROM estudiante
        WHERE id_estudiante = ?
          AND activo = 1
    ", [$id]);

    abort_if(!$estudiante, 404);

    // Obtener clientes
    $clientes = DB::select("
        SELECT
            id_cliente,
            CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2) AS nombre
        FROM cliente
        ORDER BY nombre1
    ");

    // Obtener escuelas
    $escuelas = DB::select("
        SELECT id_escuela, nombre
        FROM escuela
        ORDER BY nombre
    ");

    // Obtener grados
    $grados = DB::select("
        SELECT id_grado_escolar, nombre
        FROM grado_escolar
        ORDER BY id_grado_escolar
    ");

    return view('estudiantes.edit', compact(
        'estudiante',
        'clientes',
        'escuelas',
        'grados'
    ));
}


public function update(Request $request, $id)
{
    // Verificar que el estudiante exista y esté activo
    $estudiante = DB::selectOne("
        SELECT id_estudiante
        FROM estudiante
        WHERE id_estudiante = ?
          AND activo = 1
    ", [$id]);

    abort_if(!$estudiante, 404);

    // Validar información
    $datos = $request->validate([
        'id_cliente' => 'required|integer|exists:cliente,id_cliente',
        'id_escuela' => 'required|integer|exists:escuela,id_escuela',
        'id_grado_escolar' => 'nullable|integer|exists:grado_escolar,id_grado_escolar',

        'nombre1' => 'required|string|max:60',
        'nombre2' => 'nullable|string|max:60',
        'apellido1' => 'required|string|max:60',
        'apellido2' => 'nullable|string|max:60',

        'fecha_nacimiento' => 'nullable|date',
    ]);

    // Actualizar estudiante
    DB::update("
        UPDATE estudiante
        SET
            id_cliente = ?,
            id_escuela = ?,
            id_grado_escolar = ?,
            nombre1 = ?,
            nombre2 = ?,
            apellido1 = ?,
            apellido2 = ?,
            fecha_nacimiento = ?
        WHERE id_estudiante = ?
    ", [
        $datos['id_cliente'],
        $datos['id_escuela'],
        $datos['id_grado_escolar'] ?? null,
        $datos['nombre1'],
        $datos['nombre2'] ?? null,
        $datos['apellido1'],
        $datos['apellido2'] ?? null,
        $datos['fecha_nacimiento'] ?? null,
        $id
    ]);

    return redirect()
        ->route('estudiantes.index')
        ->with('success', 'Estudiante actualizado correctamente.');
}


public function destroy($id)
{
    // Verificar que el estudiante exista y esté activo
    $estudiante = DB::selectOne("
        SELECT id_estudiante
        FROM estudiante
        WHERE id_estudiante = ?
          AND activo = 1
    ", [$id]);

    abort_if(!$estudiante, 404);

    // Baja lógica
    DB::update("
        UPDATE estudiante
        SET activo = 0
        WHERE id_estudiante = ?
    ", [$id]);

    return redirect()
        ->route('estudiantes.index')
        ->with('success', 'Estudiante desactivado correctamente.');
}

    public function show($id)
{
    // Obtener información del estudiante
    $estudiante = DB::selectOne("
        SELECT
            e.id_estudiante,
            CONCAT_WS(' ',
                e.nombre1,
                e.nombre2,
                e.apellido1,
                e.apellido2
            ) AS nombre_estudiante,
            e.fecha_nacimiento,
            e.activo,
            c.nombre1 AS cliente_nombre,
            c.apellido1 AS cliente_apellido,
            es.nombre AS nombre_escuela,
            g.nombre AS nombre_grado
        FROM estudiante e
        INNER JOIN cliente c
            ON c.id_cliente = e.id_cliente
        INNER JOIN escuela es
            ON es.id_escuela = e.id_escuela
        LEFT JOIN grado_escolar g
            ON g.id_grado_escolar = e.id_grado_escolar
        WHERE e.id_estudiante = ?
    ", [$id]);

    abort_if(!$estudiante, 404);

    // Consultar tarjeta activa del estudiante
    $tarjeta = DB::selectOne("
        SELECT
            id_tarjeta,
            codigo_uid,
            emitida_en
        FROM tarjeta
        WHERE id_estudiante = ?
          AND id_estado_tarjeta = 1
        ORDER BY id_tarjeta DESC
        LIMIT 1
    ", [$id]);

    return view('estudiantes.show', compact(
        'estudiante',
        'tarjeta'
    ));
}


public function asignarTarjeta(Request $request, $id)
{
    // Verificar que el estudiante exista
    $estudiante = DB::selectOne("
        SELECT id_estudiante
        FROM estudiante
        WHERE id_estudiante = ?
    ", [$id]);

    abort_if(!$estudiante, 404);

    // Validar el UID
    $datos = $request->validate([
        'codigo_uid' => 'required|string|max:100|unique:tarjeta,codigo_uid',
    ], [
        'codigo_uid.required' => 'Debes ingresar el UID de la tarjeta.',
        'codigo_uid.unique' => 'Esta tarjeta ya está registrada.',
    ]);

    // Comprobar que el estudiante no tenga otra tarjeta activa
    $tarjetaExistente = DB::selectOne("
        SELECT id_tarjeta
        FROM tarjeta
        WHERE id_estudiante = ?
          AND id_estado_tarjeta = 1
        LIMIT 1
    ", [$id]);

    if ($tarjetaExistente) {
        return back()->with('error',
            'Este estudiante ya tiene una tarjeta activa.'
        );
    }

    // Registrar y asignar la tarjeta
    DB::insert("
        INSERT INTO tarjeta (
            id_estudiante,
            codigo_uid
        )
        VALUES (?, ?)
    ", [
        $id,
        $datos['codigo_uid']
    ]);

    return redirect()
        ->route('estudiantes.show', $id)
        ->with('success', 'Tarjeta RFID asignada correctamente.');
}
public function activar($id)
{
    $estudiante = DB::selectOne("
        SELECT id_estudiante
        FROM estudiante
        WHERE id_estudiante = ?
          AND activo = 0
    ", [$id]);

    abort_if(!$estudiante, 404);

    DB::update("
        UPDATE estudiante
        SET activo = 1
        WHERE id_estudiante = ?
    ", [$id]);

    return redirect()->route('estudiantes.index')
        ->with('success', 'Estudiante activado correctamente.');
}
}
