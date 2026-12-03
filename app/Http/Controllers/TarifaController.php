<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class TarifaController extends Controller
{
    public function index()
    {
    return redirect()->to(
        route('rutas.index') . '#apartado-tarifas'
    );
    }

    public function create()
    {
        $rutas = DB::select(
            "SELECT id_ruta, nombre, punto_origen, punto_destino
             FROM ruta ORDER BY nombre"
        );

        $modalidades = DB::select(
            "SELECT id_modalidad, nombre
             FROM modalidad ORDER BY id_modalidad"
        );

        return view('tarifas.create', compact('rutas', 'modalidades'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_ruta' => 'required|integer|exists:ruta,id_ruta',
            'id_modalidad' => 'required|integer|exists:modalidad,id_modalidad',
            'precio' => 'required|numeric|min:0|max:99999999.99',
            'vigente_desde' => 'required|date',
            'vigente_hasta' => 'nullable|date|after_or_equal:vigente_desde',
        ]);

        $duplicada = DB::selectOne(
            "SELECT id_tarifa FROM tarifa
             WHERE id_ruta = ?
               AND id_modalidad = ?
               AND vigente_desde = ?",
            [
                $datos['id_ruta'],
                $datos['id_modalidad'],
                $datos['vigente_desde']
            ]
        );

        if ($duplicada) {
            return back()->withInput()->withErrors([
                'vigente_desde' =>
                    'Ya existe una tarifa para esa ruta, modalidad y fecha.'
            ]);
        }

        DB::insert(
            "INSERT INTO tarifa
                (id_ruta, id_modalidad, precio, vigente_desde, vigente_hasta)
             VALUES (?, ?, ?, ?, ?)",
            [
                $datos['id_ruta'],
                $datos['id_modalidad'],
                $datos['precio'],
                $datos['vigente_desde'],
                $datos['vigente_hasta'] ?? null
            ]
        );

        return redirect()->route('rutas.index')
            ->with('success', 'Tarifa registrada correctamente.');
    }

    public function edit($id)
    {
        $tarifa = DB::selectOne(
            "SELECT * FROM tarifa WHERE id_tarifa = ?",
            [$id]
        );

        if (!$tarifa) {
            abort(404);
        }

        $rutas = DB::select(
            "SELECT id_ruta, nombre, punto_origen, punto_destino
             FROM ruta ORDER BY nombre"
        );

        $modalidades = DB::select(
            "SELECT id_modalidad, nombre
             FROM modalidad ORDER BY id_modalidad"
        );

        return view('tarifas.edit', compact(
            'tarifa', 'rutas', 'modalidades'
        ));
    }

    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'id_ruta' => 'required|integer|exists:ruta,id_ruta',
            'id_modalidad' => 'required|integer|exists:modalidad,id_modalidad',
            'precio' => 'required|numeric|min:0|max:99999999.99',
            'vigente_desde' => 'required|date',
            'vigente_hasta' => 'nullable|date|after_or_equal:vigente_desde',
        ]);

        $duplicada = DB::selectOne(
            "SELECT id_tarifa FROM tarifa
             WHERE id_ruta = ?
               AND id_modalidad = ?
               AND vigente_desde = ?
               AND id_tarifa <> ?",
            [
                $datos['id_ruta'],
                $datos['id_modalidad'],
                $datos['vigente_desde'],
                $id
            ]
        );

        if ($duplicada) {
            return back()->withInput()->withErrors([
                'vigente_desde' =>
                    'Ya existe otra tarifa con esos datos.'
            ]);
        }

        DB::update(
            "UPDATE tarifa
             SET id_ruta = ?,
                 id_modalidad = ?,
                 precio = ?,
                 vigente_desde = ?,
                 vigente_hasta = ?
             WHERE id_tarifa = ?",
            [
                $datos['id_ruta'],
                $datos['id_modalidad'],
                $datos['precio'],
                $datos['vigente_desde'],
                $datos['vigente_hasta'] ?? null,
                $id
            ]
        );

        return redirect()->route('rutas.index')
            ->with('success', 'Tarifa actualizada correctamente.');
    }

    public function destroy($id)
    {
        try {
            DB::delete(
                "DELETE FROM tarifa WHERE id_tarifa = ?",
                [$id]
            );

            return redirect()->route('rutas.index')
                ->with('success', 'Tarifa eliminada correctamente.');

        } catch (QueryException $e) {
            return redirect()->route('rutas.index')
                ->with('error',
                    'No se puede eliminar esta tarifa porque está siendo utilizada en contratos.'
                );
        }
    }

}
