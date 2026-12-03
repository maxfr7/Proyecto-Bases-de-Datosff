<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $clientes = DB::selectOne(
            'SELECT COUNT(*) AS total FROM cliente'
        )->total;

        $estudiantes = DB::selectOne(
            'SELECT COUNT(*) AS total FROM estudiante'
        )->total;

        $conductores = DB::selectOne(
            'SELECT COUNT(*) AS total FROM conductor'
        )->total;

        $buses = DB::selectOne(
            'SELECT COUNT(*) AS total FROM bus'
        )->total;

        $reservas = DB::selectOne(
            'SELECT COUNT(*) AS total FROM reserva'
        )->total;

        return view('dashboard', compact(
            'estudiantes',
            'conductores',
            'buses',
            'reservas',
            'clientes'
        ));
    }
}
