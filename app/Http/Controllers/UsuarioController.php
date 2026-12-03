<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar', '');

        $usuarios = DB::select("
            SELECT
                u.id_usuario,
                u.nombre_usuario,
                u.activo,
                r.nombre AS rol,
                c.id_cliente AS id_persona,
                CONCAT_WS(' ', c.nombre1, c.nombre2, c.apellido1, c.apellido2) AS nombre
            FROM usuario u
            JOIN rol r ON r.id_rol = u.id_rol
            JOIN cliente c ON c.id_usuario = u.id_usuario
            WHERE r.nombre = 'cliente'

            UNION ALL

            SELECT
                u.id_usuario,
                u.nombre_usuario,
                u.activo,
                r.nombre AS rol,
                co.id_conductor AS id_persona,
                CONCAT_WS(' ', co.nombre1, co.nombre2, co.apellido1, co.apellido2) AS nombre
            FROM usuario u
            JOIN rol r ON r.id_rol = u.id_rol
            JOIN conductor co ON co.id_usuario = u.id_usuario
            WHERE r.nombre = 'conductor'

            ORDER BY id_usuario DESC
        ");

        if ($buscar !== '') {
            $usuarios = array_values(array_filter($usuarios, function ($usuario) use ($buscar) {
                return stripos($usuario->nombre_usuario, $buscar) !== false
                    || stripos($usuario->nombre, $buscar) !== false
                    || stripos($usuario->rol, $buscar) !== false;
            }));
        }

        return view('usuarios.index', compact('usuarios', 'buscar'));
    }

    public function create()
    {
        $clientes = DB::select("
            SELECT id_cliente,
                CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2) AS nombre
            FROM cliente
            WHERE id_usuario IS NULL
            ORDER BY nombre1
        ");

        $conductores = DB::select("
            SELECT id_conductor,
                CONCAT_WS(' ', nombre1, nombre2, apellido1, apellido2) AS nombre
            FROM conductor
            WHERE id_usuario IS NULL
            ORDER BY nombre1
        ");

        return view('usuarios.create', compact('clientes', 'conductores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rol' => 'required|in:cliente,conductor',
            'id_persona' => 'required|integer',
            'nombre_usuario' => 'required|string|max:50|unique:usuario,nombre_usuario',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::beginTransaction();

        try {
            if ($request->rol === 'cliente') {
                $persona = DB::selectOne(
                    "SELECT id_cliente FROM cliente
                     WHERE id_cliente = ? AND id_usuario IS NULL",
                    [$request->id_persona]
                );

                $idRol = DB::selectOne(
                    "SELECT id_rol FROM rol WHERE nombre = 'cliente'"
                );
            } else {
                $persona = DB::selectOne(
                    "SELECT id_conductor FROM conductor
                     WHERE id_conductor = ? AND id_usuario IS NULL",
                    [$request->id_persona]
                );

                $idRol = DB::selectOne(
                    "SELECT id_rol FROM rol WHERE nombre = 'conductor'"
                );
            }

            if (!$persona || !$idRol) {
                throw new \Exception('La persona seleccionada no está disponible.');
            }

            DB::insert("
                INSERT INTO usuario
                    (nombre_usuario, password_hash, id_rol, activo)
                VALUES (?, ?, ?, TRUE)
            ", [
                $request->nombre_usuario,
                Hash::make($request->password),
                $idRol->id_rol
            ]);

            $idUsuario = DB::getPdo()->lastInsertId();

            if ($request->rol === 'cliente') {
                DB::update(
                    "UPDATE cliente SET id_usuario = ? WHERE id_cliente = ?",
                    [$idUsuario, $request->id_persona]
                );
            } else {
                DB::update(
                    "UPDATE conductor SET id_usuario = ? WHERE id_conductor = ?",
                    [$idUsuario, $request->id_persona]
                );
            }

            DB::commit();

            return redirect()->route('usuarios.index')
                ->with('success', 'Cuenta creada correctamente.');

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function cambiarEstado($id)
{
    $usuario = DB::selectOne("
        SELECT u.id_usuario, u.activo
        FROM usuario u
        JOIN rol r ON r.id_rol = u.id_rol
        WHERE u.id_usuario = ?
        AND r.nombre IN ('cliente', 'conductor')
    ", [$id]);

    if (!$usuario) {
        return back()->with('error', 'Usuario no encontrado.');
    }

    DB::update(
        "UPDATE usuario SET activo = ? WHERE id_usuario = ?",
        [$usuario->activo ? 0 : 1, $id]
    );

    return back()->with('success', 'Estado de la cuenta actualizado.');
}
}
