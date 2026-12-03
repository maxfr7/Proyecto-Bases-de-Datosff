<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GpsController extends Controller
{
    public function index()
    {
        $dispositivos = DB::select("
            SELECT
                dg.id_dispositivo,
                dg.codigo_dispositivo,
                b.id_bus,
                b.placa
            FROM dispositivo_gps dg
            INNER JOIN bus b ON b.id_bus = dg.id_bus
            WHERE dg.activo = TRUE
            ORDER BY b.placa
        ");

        return view('gps.index', compact('dispositivos'));
    }

    public function guardarUbicacion(Request $request)
    {
        $datos = $request->validate([
            'id_dispositivo' => 'required|integer',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
            'velocidad_kmh' => 'nullable|numeric|min:0'
        ]);

        $dispositivo = DB::selectOne("
            SELECT id_dispositivo
            FROM dispositivo_gps
            WHERE id_dispositivo = ?
              AND activo = TRUE
        ", [$datos['id_dispositivo']]);

        if (!$dispositivo) {
            return response()->json([
                'mensaje' => 'El dispositivo GPS no está activo.'
            ], 422);
        }

        DB::insert("
            INSERT INTO ubicacion_gps
                (id_dispositivo, latitud, longitud, velocidad_kmh)
            VALUES (?, ?, ?, ?)
        ", [
            $datos['id_dispositivo'],
            $datos['latitud'],
            $datos['longitud'],
            $datos['velocidad_kmh'] ?? null
        ]);

        return response()->json([
            'mensaje' => 'Ubicación guardada correctamente.'
        ]);
    }
}
