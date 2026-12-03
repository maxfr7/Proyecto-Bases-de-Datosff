<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DocumentoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar', '');

        $documentos = DB::select("
            SELECT
                dp.id_documento,
                td.nombre AS tipo_documento,
                dp.fecha_emision,
                dp.fecha_vencimiento,
                dp.ruta_archivo,
                ed.nombre AS estado,
                CASE
                    WHEN dp.id_conductor IS NOT NULL THEN
                        CONCAT_WS(' ', c.nombre1, c.nombre2,
                            c.apellido1, c.apellido2)
                    ELSE
                        CONCAT_WS(' ', t.nombre1, t.nombre2,
                            t.apellido1, t.apellido2)
                END AS propietario,
                CASE
                    WHEN dp.id_conductor IS NOT NULL THEN 'Conductor'
                    ELSE 'Tripulante'
                END AS tipo_personal
            FROM documento_personal dp
            INNER JOIN tipo_documento td
                ON td.id_tipo_documento = dp.id_tipo_documento
            INNER JOIN estado_documento ed
                ON ed.id_estado_documento = dp.id_estado_documento
            LEFT JOIN conductor c
                ON c.id_conductor = dp.id_conductor
            LEFT JOIN tripulante t
                ON t.id_tripulante = dp.id_tripulante
            WHERE td.nombre LIKE ?
               OR ed.nombre LIKE ?
               OR c.nombre1 LIKE ?
               OR t.nombre1 LIKE ?
            ORDER BY dp.id_documento DESC
        ", [
            "%{$buscar}%",
            "%{$buscar}%",
            "%{$buscar}%",
            "%{$buscar}%"
        ]);

        return view('documentos.index', compact(
            'documentos',
            'buscar'
        ));
    }

    public function create()
    {
        $tipos = DB::select("
            SELECT
                td.id_tipo_documento,
                td.nombre,
                ad.nombre AS ambito
            FROM tipo_documento td
            INNER JOIN ambito_documento ad
                ON ad.id_ambito_documento = td.id_ambito_documento
            ORDER BY td.nombre
        ");

        $conductores = DB::select("
            SELECT
                id_conductor,
                CONCAT_WS(' ', nombre1, nombre2,
                    apellido1, apellido2) AS nombre
            FROM conductor
            ORDER BY nombre1
        ");

        $tripulantes = DB::select("
            SELECT
                id_tripulante,
                CONCAT_WS(' ', nombre1, nombre2,
                    apellido1, apellido2) AS nombre
            FROM tripulante
            ORDER BY nombre1
        ");

        return view('documentos.create', compact(
            'tipos',
            'conductores',
            'tripulantes'
        ));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_tipo_documento' => 'required|exists:tipo_documento,id_tipo_documento',
            'tipo_personal' => 'required|in:conductor,tripulante',
            'id_personal' => 'required|integer',
            'fecha_emision' => 'nullable|date',
            'fecha_vencimiento' => 'nullable|date|after_or_equal:fecha_emision',
            'archivo' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        // Comprobar que exista el propietario
        if ($datos['tipo_personal'] === 'conductor') {
            $existe = DB::selectOne(
                "SELECT id_conductor FROM conductor WHERE id_conductor = ?",
                [$datos['id_personal']]
            );
        } else {
            $existe = DB::selectOne(
                "SELECT id_tripulante FROM tripulante WHERE id_tripulante = ?",
                [$datos['id_personal']]
            );
        }

        if (!$existe) {
            return back()->withInput()
                ->withErrors(['id_personal' => 'El trabajador seleccionado no existe.']);
        }

        // Comprobar que el tipo de documento aplique al trabajador
        $tipo = DB::selectOne("
            SELECT ad.nombre AS ambito
            FROM tipo_documento td
            INNER JOIN ambito_documento ad
                ON ad.id_ambito_documento = td.id_ambito_documento
            WHERE td.id_tipo_documento = ?
        ", [$datos['id_tipo_documento']]);

        if (
            $tipo->ambito !== 'ambos' &&
            $tipo->ambito !== $datos['tipo_personal']
        ) {
            return back()->withInput()
                ->withErrors(['id_tipo_documento' => 'Este documento no corresponde al trabajador seleccionado.']);
        }

        $ruta = $request->file('archivo')
            ->store('documentos', 'public');

        DB::insert("
            INSERT INTO documento_personal (
                id_tipo_documento,
                id_conductor,
                id_tripulante,
                fecha_emision,
                fecha_vencimiento,
                ruta_archivo
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ", [
            $datos['id_tipo_documento'],
            $datos['tipo_personal'] === 'conductor'
                ? $datos['id_personal'] : null,
            $datos['tipo_personal'] === 'tripulante'
                ? $datos['id_personal'] : null,
            $datos['fecha_emision'] ?? null,
            $datos['fecha_vencimiento'] ?? null,
            $ruta
        ]);

        return redirect()
            ->route('documentos.index')
            ->with('success', 'Documento registrado correctamente.');
    }
    // Aprobar documento
public function aprobar($id)
{
    $documento = DB::selectOne(
        "SELECT id_documento
         FROM documento_personal
         WHERE id_documento = ?",
        [$id]
    );

    if (!$documento) {
        return back()->with('error', 'Documento no encontrado.');
    }

    DB::update(
        "UPDATE documento_personal
         SET id_estado_documento = 2
         WHERE id_documento = ?",
        [$id]
    );

    return back()->with('success', 'Documento aprobado correctamente.');
}


// Rechazar documento
public function rechazar($id)
{
    $documento = DB::selectOne(
        "SELECT id_documento
         FROM documento_personal
         WHERE id_documento = ?",
        [$id]
    );

    if (!$documento) {
        return back()->with('error', 'Documento no encontrado.');
    }

    DB::update(
        "UPDATE documento_personal
         SET id_estado_documento = 3
         WHERE id_documento = ?",
        [$id]
    );

    return back()->with('success', 'Documento rechazado correctamente.');
}
}
