<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TripulanteController extends Controller
{
    // Pantalla principal: conductores y niñeras
   
public function trabajadores(Request $request)
{
    $buscar = $request->input('buscar', '');

    // Conductores con información de su expediente documental
    $conductores = DB::select("
        SELECT
            c.*,
            CONCAT_WS(' ', c.nombre1, c.nombre2,
                c.apellido1, c.apellido2) AS nombre_completo,
            COALESCE(vd.documentos_requeridos, 0) AS documentos_requeridos,
            COALESCE(vd.documentos_vigentes, 0) AS documentos_vigentes,
            COALESCE(vd.documentos_en_regla, 0) AS documentos_en_regla
        FROM conductor c
        LEFT JOIN v_conductor_documentos vd
            ON vd.id_conductor = c.id_conductor
        WHERE CONCAT_WS(' ', c.nombre1, c.nombre2,
                c.apellido1, c.apellido2) LIKE ?
            OR c.numero_licencia LIKE ?
            OR c.telefono LIKE ?
        ORDER BY c.id_conductor DESC
    ", ["%{$buscar}%", "%{$buscar}%", "%{$buscar}%"]);

    // Tripulantes con información de su expediente documental
    $tripulantes = DB::select("
        SELECT
            t.*,
            na.nombre AS nivel_academico,
            CONCAT_WS(' ', t.nombre1, t.nombre2,
                t.apellido1, t.apellido2) AS nombre_completo,
            COALESCE(vd.documentos_requeridos, 0) AS documentos_requeridos,
            COALESCE(vd.documentos_vigentes, 0) AS documentos_vigentes,
            COALESCE(vd.documentos_en_regla, 0) AS documentos_en_regla
        FROM tripulante t
        LEFT JOIN nivel_academico na
            ON t.id_nivel_academico = na.id_nivel_academico
        LEFT JOIN v_tripulante_documentos vd
            ON vd.id_tripulante = t.id_tripulante
        WHERE CONCAT_WS(' ', t.nombre1, t.nombre2,
                t.apellido1, t.apellido2) LIKE ?
            OR t.telefono LIKE ?
        ORDER BY t.id_tripulante DESC
    ", ["%{$buscar}%", "%{$buscar}%"]);

    return view('trabajadores.index', compact(
        'conductores',
        'tripulantes',
        'buscar'
    ));
}

    // Mostrar formulario de registro
    public function create()
    {
        $niveles = DB::select("
            SELECT * FROM nivel_academico
            ORDER BY nombre
        ");

        return view('tripulantes.create', compact('niveles'));
    }

    // Guardar niñera
    public function store(Request $request)
    {
        $request->validate([
            'nombre1' => 'required|string|max:60',
            'nombre2' => 'nullable|string|max:60',
            'apellido1' => 'required|string|max:60',
            'apellido2' => 'nullable|string|max:60',
            'telefono' => 'nullable|string|max:20',
            'fecha_nacimiento' => 'required|date',
            'id_nivel_academico' => 'nullable|exists:nivel_academico,id_nivel_academico'
        ]);

        DB::insert("
            INSERT INTO tripulante (
                nombre1, nombre2, apellido1, apellido2,
                telefono, fecha_nacimiento, id_nivel_academico
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ", [
            $request->nombre1,
            $request->nombre2,
            $request->apellido1,
            $request->apellido2,
            $request->telefono,
            $request->fecha_nacimiento,
            $request->id_nivel_academico
        ]);

        return redirect()->route('trabajadores.index')
            ->with('success', 'Niñera registrada correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $tripulante = DB::selectOne("
            SELECT * FROM tripulante
            WHERE id_tripulante = ?
        ", [$id]);

        if (!$tripulante) {
            return redirect()->route('trabajadores.index')
                ->with('error', 'No se encontró la niñera.');
        }

        $niveles = DB::select("
            SELECT * FROM nivel_academico
            ORDER BY nombre
        ");

        return view('tripulantes.edit', compact(
            'tripulante',
            'niveles'
        ));
    }

    // Actualizar niñera
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre1' => 'required|string|max:60',
            'nombre2' => 'nullable|string|max:60',
            'apellido1' => 'required|string|max:60',
            'apellido2' => 'nullable|string|max:60',
            'telefono' => 'nullable|string|max:20',
            'fecha_nacimiento' => 'required|date',
            'id_nivel_academico' => 'nullable|exists:nivel_academico,id_nivel_academico'
        ]);

        DB::update("
            UPDATE tripulante
            SET nombre1 = ?,
                nombre2 = ?,
                apellido1 = ?,
                apellido2 = ?,
                telefono = ?,
                fecha_nacimiento = ?,
                id_nivel_academico = ?
            WHERE id_tripulante = ?
        ", [
            $request->nombre1,
            $request->nombre2,
            $request->apellido1,
            $request->apellido2,
            $request->telefono,
            $request->fecha_nacimiento,
            $request->id_nivel_academico,
            $id
        ]);

        return redirect()->route('trabajadores.index')
            ->with('success', 'Datos de la niñera actualizados.');
    }

    // Activar o desactivar sin eliminar registros
    public function cambiarEstado($id)
    {
        $tripulante = DB::selectOne("
            SELECT activo FROM tripulante
            WHERE id_tripulante = ?
        ", [$id]);

        if (!$tripulante) {
            return redirect()->route('trabajadores.index')
                ->with('error', 'No se encontró la niñera.');
        }

        DB::update("
            UPDATE tripulante
            SET activo = ?
            WHERE id_tripulante = ?
        ", [$tripulante->activo ? 0 : 1, $id]);

        return redirect()->route('trabajadores.index')
            ->with('success', 'Estado de la niñera actualizado.');
    }
}
