<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $datos = $request->validate([
            'nombre_usuario' => 'required|string',
            'password' => 'required|string'
        ]);

        $usuario = DB::selectOne("
            SELECT
                u.id_usuario,
                u.nombre_usuario,
                u.password_hash,
                u.id_rol,
                u.activo,
                r.nombre AS rol
            FROM usuario u
            INNER JOIN rol r
                ON u.id_rol = r.id_rol
            WHERE u.nombre_usuario = ?
            LIMIT 1
        ", [$datos['nombre_usuario']]);

        if (
            !$usuario ||
            !$usuario->activo ||
            !Hash::check($datos['password'], $usuario->password_hash)
        ) {
            return back()
                ->withErrors([
                    'login' => 'Usuario o contraseña incorrectos.'
                ])
                ->onlyInput('nombre_usuario');
        }

        $request->session()->regenerate();

        $request->session()->put('usuario', [
            'id_usuario' => $usuario->id_usuario,
            'nombre_usuario' => $usuario->nombre_usuario,
            'id_rol' => $usuario->id_rol,
            'rol' => $usuario->rol
        ]);

        switch ($usuario->rol) {
            case 'administrador':
                return redirect()->route('admin.dashboard');

            case 'cliente':
                return redirect()->route('cliente.inicio');

            case 'conductor':
                return redirect()->route('conductor.inicio');

            default:
                $request->session()->invalidate();

                return redirect()->route('login');
        }
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
