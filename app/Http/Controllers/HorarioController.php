<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class HorarioController extends Controller
{
    private function catalogos()
    {
        return [
            'rutas' => DB::select("
                SELECT id_ruta, nombre
                FROM ruta
                ORDER BY nombre
            "),
            'buses' => DB::select("
                SELECT id_bus, placa
                FROM bus
                ORDER BY placa
            "),
            'conductores' => DB::select("
                SELECT id_conductor,
                    CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2) AS nombre
                FROM conductor
                WHERE activo = 1
                ORDER BY nombre1, apellido1
            "),
            'tripulantes' => DB::select("
                SELECT id_tripulante,
                    CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2) AS nombre
                FROM tripulante
                WHERE activo = 1
                ORDER BY nombre1, apellido1
            "),
            'dias' => DB::select("
                SELECT id_dia_semana, nombre
                FROM dia_semana
                ORDER BY id_dia_semana
            "),
        ];
    }

    public function create()
    {
        $catalogos = $this->catalogos();

        return view('horarios.create', $catalogos);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_ruta' => 'required|exists:ruta,id_ruta',
            'id_bus' => 'required|exists:bus,id_bus',
            'id_conductor' => 'required|exists:conductor,id_conductor',
            'id_ninera' => 'required|exists:tripulante,id_tripulante',
            'id_dia_semana' => 'required|exists:dia_semana,id_dia_semana',
            'hora_salida' => 'required|date_format:H:i',
            'hora_llegada' => 'required|date_format:H:i|after:hora_salida',
        ]);

        DB::insert("
            INSERT INTO horario (
                id_ruta, id_bus, id_conductor, id_ninera,
                id_dia_semana, hora_salida, hora_llegada, activo
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, 1)
        ", [
            $datos['id_ruta'],
            $datos['id_bus'],
            $datos['id_conductor'],
            $datos['id_ninera'],
            $datos['id_dia_semana'],
            $datos['hora_salida'],
            $datos['hora_llegada'],
        ]);

        return redirect()->route('rutas.index')
            ->with('success', 'Horario registrado correctamente.');
    }

    public function edit($id)
    {
        $horario = DB::selectOne("
            SELECT *
            FROM horario
            WHERE id_horario = ?
        ", [$id]);

        if (!$horario) {
            abort(404);
        }

        $catalogos = $this->catalogos();

        return view('horarios.edit', array_merge(
            ['horario' => $horario],
            $catalogos
        ));
    }

    public function update(Request $request, $id)
    {
        $horario = DB::selectOne("
            SELECT id_horario
            FROM horario
            WHERE id_horario = ?
        ", [$id]);

        if (!$horario) {
            abort(404);
        }

        $datos = $request->validate([
            'id_ruta' => 'required|exists:ruta,id_ruta',
            'id_bus' => 'required|exists:bus,id_bus',
            'id_conductor' => 'required|exists:conductor,id_conductor',
            'id_ninera' => 'required|exists:tripulante,id_tripulante',
            'id_dia_semana' => 'required|exists:dia_semana,id_dia_semana',
            'hora_salida' => 'required|date_format:H:i',
            'hora_llegada' => 'required|date_format:H:i|after:hora_salida',
        ]);

        DB::update("
            UPDATE horario
            SET id_ruta = ?,
                id_bus = ?,
                id_conductor = ?,
                id_ninera = ?,
                id_dia_semana = ?,
                hora_salida = ?,
                hora_llegada = ?
            WHERE id_horario = ?
        ", [
            $datos['id_ruta'],
            $datos['id_bus'],
            $datos['id_conductor'],
            $datos['id_ninera'],
            $datos['id_dia_semana'],
            $datos['hora_salida'],
            $datos['hora_llegada'],
            $id,
        ]);

        return redirect()->route('rutas.index')
            ->with('success', 'Horario actualizado correctamente.');
    }

    public function destroy($id)
    {
        $horario = DB::selectOne("
            SELECT id_horario
            FROM horario
            WHERE id_horario = ?
        ", [$id]);

        if (!$horario) {
            abort(404);
        }

        try {
            DB::delete("
                DELETE FROM horario
                WHERE id_horario = ?
            ", [$id]);

            return redirect()->route('rutas.index')
                ->with('success', 'Horario eliminado correctamente.');

        } catch (QueryException $e) {
            return redirect()->route('rutas.index')
                ->with('error', 'No se puede eliminar este horario porque tiene reservas u otros registros relacionados.');
        }
    }
}
