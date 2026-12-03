<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class RutaController extends Controller
{
    // Mostrar listado de rutas

public function index(Request $request)
{
    $buscar = $request->input('buscar', '');
    $filtro = "%{$buscar}%";

    // 1. CONSULTAR RUTAS
    $rutas = DB::select("
        SELECT
            r.id_ruta,
            r.nombre,
            r.punto_origen,
            r.punto_destino,
            ts.nombre AS nombre_tipo_servicio,
            e.nombre AS nombre_escuela
        FROM ruta r
        INNER JOIN tipo_servicio ts
            ON r.id_tipo_servicio = ts.id_tipo_servicio
        LEFT JOIN escuela e
            ON r.id_escuela = e.id_escuela
        WHERE r.nombre LIKE ?
            OR r.punto_origen LIKE ?
            OR r.punto_destino LIKE ?
            OR ts.nombre LIKE ?
            OR e.nombre LIKE ?
        ORDER BY r.id_ruta DESC
    ", [$filtro, $filtro, $filtro, $filtro, $filtro]);

    // 2. CONSULTAR HORARIOS
    $horarios = DB::select("
        SELECT
            h.id_horario,
            r.nombre AS nombre_ruta,
            b.placa,
            CONCAT_WS(' ',
                c.nombre1, c.nombre2,
                c.apellido1, c.apellido2
            ) AS nombre_conductor,
            CONCAT_WS(' ',
                t.nombre1, t.nombre2,
                t.apellido1, t.apellido2
            ) AS nombre_ninera,
            d.nombre AS dia,
            h.hora_salida,
            h.hora_llegada,
            h.activo
        FROM horario h
        INNER JOIN ruta r
            ON h.id_ruta = r.id_ruta
        INNER JOIN bus b
            ON h.id_bus = b.id_bus
        INNER JOIN conductor c
            ON h.id_conductor = c.id_conductor
        INNER JOIN tripulante t
            ON h.id_ninera = t.id_tripulante
        INNER JOIN dia_semana d
            ON h.id_dia_semana = d.id_dia_semana
        WHERE r.nombre LIKE ?
            OR b.placa LIKE ?
            OR c.nombre1 LIKE ?
            OR c.apellido1 LIKE ?
            OR t.nombre1 LIKE ?
            OR t.apellido1 LIKE ?
            OR d.nombre LIKE ?
        ORDER BY d.id_dia_semana, h.hora_salida
    ", [
        $filtro, $filtro, $filtro, $filtro,
        $filtro, $filtro, $filtro
    ]);

    // 3. CONSULTAR ESCUELAS
    $escuelas = DB::select("
        SELECT
            e.id_escuela,
            e.nombre,
            e.direccion,
            ce.nombre AS calendario
        FROM escuela e
        INNER JOIN calendario_educativo ce
            ON e.id_calendario = ce.id_calendario
        WHERE e.nombre LIKE ?
            OR e.direccion LIKE ?
            OR ce.nombre LIKE ?
        ORDER BY e.nombre
    ", [$filtro, $filtro, $filtro]);

    $tarifas = DB::select("
        SELECT
            t.id_tarifa,
            t.precio,
            t.vigente_desde,
            t.vigente_hasta,
            r.nombre AS ruta,
            r.punto_origen,
            r.punto_destino,
            m.nombre AS modalidad
        FROM tarifa t
        INNER JOIN ruta r ON t.id_ruta = r.id_ruta
        INNER JOIN modalidad m ON t.id_modalidad = m.id_modalidad
        ORDER BY t.id_tarifa DESC
        ");
        // 5. CONSULTAR VIAJES
    $viajes = DB::select("
        SELECT
            v.id_viaje,
            v.fecha,
            v.inicio_real,
            v.fin_real,

            ev.nombre AS estado,

            h.hora_salida,
            h.hora_llegada,

            r.nombre AS nombre_ruta,
            r.punto_origen,
            r.punto_destino,

            b.placa,

            CONCAT_WS(' ',
                c.nombre1, c.nombre2,
                c.apellido1, c.apellido2
            ) AS nombre_conductor,

            CONCAT_WS(' ',
                t.nombre1, t.nombre2,
                t.apellido1, t.apellido2
            ) AS nombre_ninera,

            d.nombre AS dia

        FROM viaje v

        INNER JOIN horario h
            ON v.id_horario = h.id_horario

        INNER JOIN ruta r
            ON h.id_ruta = r.id_ruta

        INNER JOIN bus b
            ON h.id_bus = b.id_bus

        INNER JOIN conductor c
            ON h.id_conductor = c.id_conductor

        INNER JOIN tripulante t
            ON h.id_ninera = t.id_tripulante

        INNER JOIN dia_semana d
            ON h.id_dia_semana = d.id_dia_semana

        INNER JOIN estado_viaje ev
            ON v.id_estado_viaje = ev.id_estado_viaje

        WHERE
            r.nombre LIKE ?
            OR b.placa LIKE ?
            OR c.nombre1 LIKE ?
            OR c.apellido1 LIKE ?
            OR t.nombre1 LIKE ?
            OR t.apellido1 LIKE ?
            OR ev.nombre LIKE ?

        ORDER BY v.fecha DESC, h.hora_salida DESC
    ", [
        $filtro,
        $filtro,
        $filtro,
        $filtro,
        $filtro,
        $filtro,
        $filtro
    ]);


    return view('rutas.index', compact(
        'rutas',
        'horarios',
        'escuelas',
        'buscar',
        'tarifas',
        'viajes'
    ));


}


    // Mostrar formulario de registro
    public function create()
    {
        $tiposServicio = DB::select("
            SELECT id_tipo_servicio, nombre
            FROM tipo_servicio
            ORDER BY nombre
        ");

        $escuelas = DB::select("
            SELECT id_escuela, nombre
            FROM escuela
            ORDER BY nombre
        ");

        return view('rutas.create', compact(
            'tiposServicio',
            'escuelas'
        ));
    }

    // Guardar ruta
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'punto_origen' => 'required|string|max:150',
            'punto_destino' => 'required|string|max:150',
            'id_tipo_servicio' => 'required|exists:tipo_servicio,id_tipo_servicio',
            'id_escuela' => 'nullable|exists:escuela,id_escuela',
        ]);

        DB::insert("
            INSERT INTO ruta (
                nombre,
                punto_origen,
                punto_destino,
                id_tipo_servicio,
                id_escuela
            )
            VALUES (?, ?, ?, ?, ?)
        ", [
            $datos['nombre'],
            $datos['punto_origen'],
            $datos['punto_destino'],
            $datos['id_tipo_servicio'],
            $datos['id_escuela'] ?? null
        ]);

        return redirect()
            ->route('rutas.index')
            ->with('success', 'Ruta registrada correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $ruta = DB::selectOne("
            SELECT *
            FROM ruta
            WHERE id_ruta = ?
        ", [$id]);

        if (!$ruta) {
            abort(404);
        }

        $tiposServicio = DB::select("
            SELECT id_tipo_servicio, nombre
            FROM tipo_servicio
            ORDER BY nombre
        ");

        $escuelas = DB::select("
            SELECT id_escuela, nombre
            FROM escuela
            ORDER BY nombre
        ");

        return view('rutas.edit', compact(
            'ruta',
            'tiposServicio',
            'escuelas'
        ));
    }

    // Actualizar ruta
    public function update(Request $request, $id)
    {
        $ruta = DB::selectOne("
            SELECT id_ruta
            FROM ruta
            WHERE id_ruta = ?
        ", [$id]);

        if (!$ruta) {
            abort(404);
        }

        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'punto_origen' => 'required|string|max:150',
            'punto_destino' => 'required|string|max:150',
            'id_tipo_servicio' => 'required|exists:tipo_servicio,id_tipo_servicio',
            'id_escuela' => 'nullable|exists:escuela,id_escuela',
        ]);

        DB::update("
            UPDATE ruta
            SET
                nombre = ?,
                punto_origen = ?,
                punto_destino = ?,
                id_tipo_servicio = ?,
                id_escuela = ?
            WHERE id_ruta = ?
        ", [
            $datos['nombre'],
            $datos['punto_origen'],
            $datos['punto_destino'],
            $datos['id_tipo_servicio'],
            $datos['id_escuela'] ?? null,
            $id
        ]);

        return redirect()
            ->route('rutas.index')
            ->with('success', 'Ruta actualizada correctamente.');
    }

    // Eliminar ruta
    public function destroy($id)
    {
        $ruta = DB::selectOne("
            SELECT id_ruta
            FROM ruta
            WHERE id_ruta = ?
        ", [$id]);

        if (!$ruta) {
            abort(404);
        }

        try {
            DB::delete("
                DELETE FROM ruta
                WHERE id_ruta = ?
            ", [$id]);

            return redirect()
                ->route('rutas.index')
                ->with('success', 'Ruta eliminada correctamente.');

        } catch (QueryException $e) {
            return redirect()
                ->route('rutas.index')
                ->with('error', 'No se puede eliminar esta ruta porque tiene viajes u otros registros relacionados.');
        }
    }



}
