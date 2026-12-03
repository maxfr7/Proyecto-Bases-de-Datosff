<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class BusController extends Controller
{
    // Mostrar listado de buses
    public function index(Request $request)
    {

        $buscar = $request->input('buscar');

       $sql = "
    SELECT
        b.id_bus,
        b.placa,
        b.anio,
        b.numero_asientos,
        m.nombre AS nombre_modelo,
        ma.nombre AS nombre_marca,
        e.nombre AS nombre_estado,
        dg.id_dispositivo,
        dg.codigo_dispositivo,
        dg.activo AS gps_activo
    FROM bus b
    INNER JOIN modelo_bus m
        ON b.id_modelo_bus = m.id_modelo_bus
    INNER JOIN marca_bus ma
        ON m.id_marca_bus = ma.id_marca_bus
    INNER JOIN estado_bus e
        ON b.id_estado_bus = e.id_estado_bus
    LEFT JOIN dispositivo_gps dg
        ON dg.id_bus = b.id_bus
        AND dg.activo = TRUE
";

        $parametros = [];

        if ($buscar) {
            $sql .= "
                WHERE b.placa LIKE ?
                OR m.nombre LIKE ?
                OR ma.nombre LIKE ?
            ";

            $parametros = [
                "%{$buscar}%",
                "%{$buscar}%",
                "%{$buscar}%"
            ];
        }

        $sql .= " ORDER BY b.id_bus DESC";

        $buses = DB::select($sql, $parametros);

        return view('buses.index', compact('buses', 'buscar'));
    }

    // Mostrar formulario
    public function create()
    {
        $marcas = DB::select("
            SELECT id_marca_bus, nombre
            FROM marca_bus
            ORDER BY nombre
        ");

        $estados = DB::select("
            SELECT id_estado_bus, nombre
            FROM estado_bus
            ORDER BY nombre
        ");

        $modelos = [];

        return view('buses.create', compact(
            'marcas',
            'estados',
            'modelos'
        ));
    }

    // Obtener modelos según la marca seleccionada
    public function modelosPorMarca($id)
    {
        $modelos = DB::select("
            SELECT id_modelo_bus, nombre
            FROM modelo_bus
            WHERE id_marca_bus = ?
            ORDER BY nombre
        ", [$id]);

        return response()->json($modelos);
    }

    // Guardar bus
    public function store(Request $request)
    {
        $datos = $request->validate([
            'placa' => 'required|string|max:15|unique:bus,placa',
            'id_marca_bus' => 'required|exists:marca_bus,id_marca_bus',
            'id_modelo_bus' => 'required|exists:modelo_bus,id_modelo_bus',
            'anio' => 'nullable|integer|min:1950|max:' . date('Y'),
            'numero_asientos' => 'required|integer|min:1|max:255',
            'id_estado_bus' => 'required|exists:estado_bus,id_estado_bus',
        ]);

        // Comprobar que el modelo pertenezca a la marca seleccionada
        $modeloValido = DB::selectOne("
            SELECT id_modelo_bus
            FROM modelo_bus
            WHERE id_modelo_bus = ?
            AND id_marca_bus = ?
        ", [
            $datos['id_modelo_bus'],
            $datos['id_marca_bus']
        ]);

        if (!$modeloValido) {
            return back()
                ->withErrors([
                    'id_modelo_bus' => 'El modelo no corresponde a la marca seleccionada.'
                ])
                ->withInput();
        }

        DB::insert("
            INSERT INTO bus (
                placa,
                id_modelo_bus,
                anio,
                numero_asientos,
                id_estado_bus
            )
            VALUES (?, ?, ?, ?, ?)
        ", [
            $datos['placa'],
            $datos['id_modelo_bus'],
            $datos['anio'],
            $datos['numero_asientos'],
            $datos['id_estado_bus']
        ]);

        return redirect()
            ->route('buses.index')
            ->with('success', 'Bus registrado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $bus = DB::selectOne("
            SELECT
                b.*,
                m.id_marca_bus
            FROM bus b
            INNER JOIN modelo_bus m
                ON b.id_modelo_bus = m.id_modelo_bus
            WHERE b.id_bus = ?
        ", [$id]);

        if (!$bus) {
            abort(404);
        }

        $marcas = DB::select("
            SELECT id_marca_bus, nombre
            FROM marca_bus
            ORDER BY nombre
        ");

        $modelos = DB::select("
            SELECT id_modelo_bus, nombre
            FROM modelo_bus
            WHERE id_marca_bus = ?
            ORDER BY nombre
        ", [$bus->id_marca_bus]);

        $estados = DB::select("
            SELECT id_estado_bus, nombre
            FROM estado_bus
            ORDER BY nombre
        ");

        return view('buses.edit', compact(
            'bus',
            'marcas',
            'modelos',
            'estados'
        ));
    }

    // Actualizar bus
    public function update(Request $request, $id)
    {
        $bus = DB::selectOne("
            SELECT id_bus
            FROM bus
            WHERE id_bus = ?
        ", [$id]);

        if (!$bus) {
            abort(404);
        }

        $datos = $request->validate([
            'placa' => 'required|string|max:15|unique:bus,placa,' . $id . ',id_bus',
            'id_marca_bus' => 'required|exists:marca_bus,id_marca_bus',
            'id_modelo_bus' => 'required|exists:modelo_bus,id_modelo_bus',
            'anio' => 'nullable|integer|min:1950|max:' . date('Y'),
            'numero_asientos' => 'required|integer|min:1|max:255',
            'id_estado_bus' => 'required|exists:estado_bus,id_estado_bus',
        ]);

        // Verificar que el modelo pertenezca a la marca
        $modeloValido = DB::selectOne("
            SELECT id_modelo_bus
            FROM modelo_bus
            WHERE id_modelo_bus = ?
            AND id_marca_bus = ?
        ", [
            $datos['id_modelo_bus'],
            $datos['id_marca_bus']
        ]);

        if (!$modeloValido) {
            return back()
                ->withErrors([
                    'id_modelo_bus' => 'El modelo no corresponde a la marca seleccionada.'
                ])
                ->withInput();
        }

        DB::update("
            UPDATE bus
            SET
                placa = ?,
                id_modelo_bus = ?,
                anio = ?,
                numero_asientos = ?,
                id_estado_bus = ?
            WHERE id_bus = ?
        ", [
            $datos['placa'],
            $datos['id_modelo_bus'],
            $datos['anio'],
            $datos['numero_asientos'],
            $datos['id_estado_bus'],
            $id
        ]);

        return redirect()
            ->route('buses.index')
            ->with('success', 'Bus actualizado correctamente.');
    }

    public function destroy($id)
    {
        $bus = DB::selectOne("
            SELECT id_bus
            FROM bus
            WHERE id_bus = ?
        ", [$id]);

        if (!$bus) {
            abort(404);
        }

        try {
            DB::delete("
                DELETE FROM bus
                WHERE id_bus = ?
            ", [$id]);

            return redirect()
                ->route('buses.index')
                ->with('success', 'Bus eliminado correctamente.');

        } catch (QueryException $e) {
            return redirect()
                ->route('buses.index')
                ->with('error', 'No se puede eliminar este bus porque tiene viajes u otros registros relacionados.');
        }
    }
// Registrar o reemplazar dispositivo GPS
public function guardarGps(Request $request, $id)
{
    $datos = $request->validate([
        'codigo_dispositivo' => 'required|string|max:40|unique:dispositivo_gps,codigo_dispositivo'
    ]);

    $bus = DB::selectOne("
        SELECT id_bus
        FROM bus
        WHERE id_bus = ?
    ", [$id]);

    if (!$bus) {
        abort(404);
    }

    try {

        DB::transaction(function () use ($id, $datos) {

            // Desactivar el dispositivo anterior
            DB::update("
                UPDATE dispositivo_gps
                SET activo = FALSE
                WHERE id_bus = ?
                AND activo = TRUE
            ", [$id]);

            // Registrar el nuevo dispositivo
            DB::insert("
                INSERT INTO dispositivo_gps (
                    id_bus,
                    codigo_dispositivo,
                    activo
                )
                VALUES (?, ?, TRUE)
            ", [
                $id,
                $datos['codigo_dispositivo']
            ]);

        });

        return redirect()
            ->route('buses.index')
            ->with('success', 'Dispositivo GPS asignado correctamente.');

    } catch (\Illuminate\Database\QueryException $e) {

        return back()
            ->with('error', 'No se pudo registrar el dispositivo GPS. Comprueba que el código no esté utilizado.');

    }
}

}
