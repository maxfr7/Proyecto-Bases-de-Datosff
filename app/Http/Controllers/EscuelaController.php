<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class EscuelaController extends Controller
{
    public function create()
    {
        $calendarios = DB::select("
            SELECT id_calendario, nombre
            FROM calendario_educativo
            ORDER BY nombre
        ");

        return view('escuelas.create', compact('calendarios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'direccion' => 'nullable|string|max:200',
            'id_calendario' => 'required|exists:calendario_educativo,id_calendario',
        ]);

        DB::insert("
            INSERT INTO escuela (nombre, direccion, id_calendario)
            VALUES (?, ?, ?)
        ", [
            $datos['nombre'],
            $datos['direccion'] ?? null,
            $datos['id_calendario'],
        ]);

        return redirect()->route('rutas.index')
            ->with('success', 'Escuela registrada correctamente.');
    }

    public function edit($id)
    {
        $escuela = DB::selectOne("
            SELECT *
            FROM escuela
            WHERE id_escuela = ?
        ", [$id]);

        if (!$escuela) {
            abort(404);
        }

        $calendarios = DB::select("
            SELECT id_calendario, nombre
            FROM calendario_educativo
            ORDER BY nombre
        ");

        return view('escuelas.edit', compact(
            'escuela',
            'calendarios'
        ));
    }

    public function update(Request $request, $id)
    {
        $escuela = DB::selectOne("
            SELECT id_escuela
            FROM escuela
            WHERE id_escuela = ?
        ", [$id]);

        if (!$escuela) {
            abort(404);
        }

        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'direccion' => 'nullable|string|max:200',
            'id_calendario' => 'required|exists:calendario_educativo,id_calendario',
        ]);

        DB::update("
            UPDATE escuela
            SET nombre = ?, direccion = ?, id_calendario = ?
            WHERE id_escuela = ?
        ", [
            $datos['nombre'],
            $datos['direccion'] ?? null,
            $datos['id_calendario'],
            $id,
        ]);

        return redirect()->route('rutas.index')
            ->with('success', 'Escuela actualizada correctamente.');
    }

    public function destroy($id)
    {
        $escuela = DB::selectOne("
            SELECT id_escuela
            FROM escuela
            WHERE id_escuela = ?
        ", [$id]);

        if (!$escuela) {
            abort(404);
        }

        try {
            DB::delete("
                DELETE FROM escuela
                WHERE id_escuela = ?
            ", [$id]);

            return redirect()->route('rutas.index')
                ->with('success', 'Escuela eliminada correctamente.');

        } catch (QueryException $e) {
            return redirect()->route('rutas.index')
                ->with('error', 'No se puede eliminar esta escuela porque tiene estudiantes o rutas relacionadas.');
        }
    }
}
