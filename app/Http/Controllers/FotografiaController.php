<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FotografiaController extends Controller
{
    
public function index(Request $request)
{
    $buscar = trim($request->buscar ?? '');

    $sql = "SELECT
                f.*,
                CASE
                    WHEN f.id_bus IS NOT NULL THEN 'Bus'
                    WHEN f.id_conductor IS NOT NULL THEN 'Conductor'
                    WHEN f.id_tripulante IS NOT NULL THEN 'Tripulante'
                END AS tipo_propietario,

                CASE
                    WHEN f.id_bus IS NOT NULL THEN b.placa
                    WHEN f.id_conductor IS NOT NULL THEN
                        CONCAT_WS(' ', c.nombre1, c.nombre2, c.apellido1, c.apellido2)
                    WHEN f.id_tripulante IS NOT NULL THEN
                        CONCAT_WS(' ', t.nombre1, t.nombre2, t.apellido1, t.apellido2)
                END AS propietario

            FROM foto f
            LEFT JOIN bus b ON b.id_bus = f.id_bus
            LEFT JOIN conductor c ON c.id_conductor = f.id_conductor
            LEFT JOIN tripulante t ON t.id_tripulante = f.id_tripulante";

    $parametros = [];

    if ($buscar !== '') {
        $valor = "%{$buscar}%";

        $sql .= " WHERE
                    CASE
                        WHEN f.id_bus IS NOT NULL THEN 'Bus'
                        WHEN f.id_conductor IS NOT NULL THEN 'Conductor'
                        WHEN f.id_tripulante IS NOT NULL THEN 'Tripulante'
                    END LIKE ?

                    OR (
                        CONCAT_WS(' ',
                            c.nombre1, c.nombre2, c.apellido1, c.apellido2
                        ) LIKE ?
                        OR CONCAT_WS(' ',
                            t.nombre1, t.nombre2, t.apellido1, t.apellido2
                        ) LIKE ?
                        OR b.placa LIKE ?
                    )

                    OR f.descripcion LIKE ?";

        $parametros = [
            $valor, // Tipo de propietario
            $valor, // Nombre del conductor
            $valor, // Nombre del tripulante
            $valor, // Placa del bus
            $valor  // Descripción
        ];
    }

    $sql .= " ORDER BY f.subida_en DESC";

    $fotografias = DB::select($sql, $parametros);

    return view('fotografias.index', compact('fotografias', 'buscar'));
}

    public function create()
    {
        $buses = DB::select(
            "SELECT id_bus, placa FROM bus ORDER BY placa"
        );

        $conductores = DB::select(
            "SELECT id_conductor,
                    CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2) AS nombre
             FROM conductor
             ORDER BY nombre1"
        );

        $tripulantes = DB::select(
            "SELECT id_tripulante,
                    CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2) AS nombre
             FROM tripulante
             ORDER BY nombre1"
        );

        return view('fotografias.create', compact(
            'buses',
            'conductores',
            'tripulantes'
        ));
    }

    public function store(Request $request)
    {

        $request->validate([
            'tipo_propietario' => 'required|in:bus,conductor,tripulante',
            'id_propietario' => 'required|integer',
            'descripcion' => 'nullable|string|max:150',
            'archivo' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'es_principal' => 'nullable|boolean',
        ]);

        // Determinar la tabla y la columna según el propietario.
        $configuracion = [
            'bus' => [
                'tabla' => 'bus',
                'columna' => 'id_bus',
            ],
            'conductor' => [
                'tabla' => 'conductor',
                'columna' => 'id_conductor',
            ],
            'tripulante' => [
                'tabla' => 'tripulante',
                'columna' => 'id_tripulante',
            ],
        ];

        $tipo = $request->tipo_propietario;
        $tabla = $configuracion[$tipo]['tabla'];
        $columna = $configuracion[$tipo]['columna'];

        $propietario = DB::selectOne(
            "SELECT {$columna} FROM {$tabla} WHERE {$columna} = ?",
            [$request->id_propietario]
        );

        if (!$propietario) {
            return back()
                ->withInput()
                ->withErrors(['id_propietario' => 'El propietario seleccionado no existe.']);
        }

        $esPrincipal = $request->boolean('es_principal');

        $ruta = $request->file('archivo')->store('fotografias', 'public');

        try {
            DB::transaction(function () use (
                $tipo,
                $columna,
                $request,
                $esPrincipal,
                $ruta
            ) {
                $idBus = $tipo === 'bus' ? $request->id_propietario : null;
                $idConductor = $tipo === 'conductor' ? $request->id_propietario : null;
                $idTripulante = $tipo === 'tripulante' ? $request->id_propietario : null;

                // Si será principal, quitar esa condición a las anteriores del mismo propietario.
                if ($esPrincipal) {
                    DB::update(
                        "UPDATE foto SET es_principal = FALSE WHERE {$columna} = ?",
                        [$request->id_propietario]
                    );
                }

                DB::insert(
                    "INSERT INTO foto
                    (id_bus, id_conductor, id_tripulante, ruta_archivo,
                     descripcion, es_principal, activa)
                    VALUES (?, ?, ?, ?, ?, ?, TRUE)",
                    [
                        $idBus,
                        $idConductor,
                        $idTripulante,
                        $ruta,
                        $request->descripcion,
                        $esPrincipal,
                    ]
                );
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($ruta);
            throw $e;
        }

        return redirect()
            ->route('fotografias.index')
            ->with('success', 'Fotografía registrada correctamente.');
    }
    // Abrir fotografía en tamaño completo
public function ver($id)
{
    $foto = DB::selectOne(
        "SELECT * FROM foto WHERE id_foto = ?",
        [$id]
    );

    if (!$foto) {
        abort(404, 'Fotografía no encontrada.');
    }

    if (!Storage::disk('public')->exists($foto->ruta_archivo)) {
        abort(404, 'Archivo no encontrado.');
    }

    return redirect(
        asset('storage/' . $foto->ruta_archivo)
    );
}


// Marcar fotografía como principal
public function principal($id)
{
    $foto = DB::selectOne(
        "SELECT * FROM foto WHERE id_foto = ?",
        [$id]
    );

    if (!$foto) {
        return back()->with('error', 'Fotografía no encontrada.');
    }

    // Identificar al propietario de la fotografía
    if ($foto->id_bus !== null) {
        $columna = 'id_bus';
        $propietario = $foto->id_bus;
    } elseif ($foto->id_conductor !== null) {
        $columna = 'id_conductor';
        $propietario = $foto->id_conductor;
    } else {
        $columna = 'id_tripulante';
        $propietario = $foto->id_tripulante;
    }

    DB::transaction(function () use ($foto, $columna, $propietario) {

        // Quitar el estado principal de las demás fotografías
        DB::update(
            "UPDATE foto SET es_principal = FALSE WHERE {$columna} = ?",
            [$propietario]
        );

        // Marcar esta fotografía como principal
        DB::update(
            "UPDATE foto SET es_principal = TRUE WHERE id_foto = ?",
            [$foto->id_foto]
        );
    });

    return back()->with('success', 'Fotografía principal actualizada.');
}


// Activar o desactivar fotografía
public function cambiarEstado($id)
{
    $foto = DB::selectOne(
        "SELECT * FROM foto WHERE id_foto = ?",
        [$id]
    );

    if (!$foto) {
        return back()->with('error', 'Fotografía no encontrada.');
    }

    $nuevoEstado = !$foto->activa;

    DB::update(
        "UPDATE foto SET activa = ? WHERE id_foto = ?",
        [$nuevoEstado, $id]
    );

    return back()->with(
        'success',
        $nuevoEstado
            ? 'Fotografía activada correctamente.'
            : 'Fotografía desactivada correctamente.'
    );
}


// Eliminar fotografía
public function destroy($id)
{
    $foto = DB::selectOne(
        "SELECT * FROM foto WHERE id_foto = ?",
        [$id]
    );

    if (!$foto) {
        return back()->with('error', 'Fotografía no encontrada.');
    }

    // Eliminar el archivo físico
    Storage::disk('public')->delete($foto->ruta_archivo);

    // Eliminar el registro de la base de datos
    DB::delete(
        "DELETE FROM foto WHERE id_foto = ?",
        [$id]
    );

    return redirect()->route('fotografias.index')
        ->with('success', 'Fotografía eliminada correctamente.');
}
}
