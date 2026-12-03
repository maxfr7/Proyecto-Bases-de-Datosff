
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ConductorController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\GpsController;
use App\Http\Controllers\RutaController;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\TripulanteController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\EscuelaController;
use App\Http\Controllers\TarifaController;
use App\Http\Controllers\ViajeController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\FotografiaController;
use App\Http\Controllers\UsuarioController;

// Login
Route::get('/login', [AuthController::class, 'mostrarLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.validar');

// Cerrar sesión
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Administrador
Route::middleware(['rol:administrador'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::get('/estudiantes', [EstudianteController::class, 'index'])
            ->name('estudiantes.index');

        Route::get('/estudiantes/crear', [EstudianteController::class, 'create'])
            ->name('estudiantes.create');

        Route::post('/estudiantes', [EstudianteController::class, 'store'])
            ->name('estudiantes.store');

        Route::get('/estudiantes/{id}/editar', [EstudianteController::class, 'edit'])
            ->name('estudiantes.edit');

        Route::put('/estudiantes/{id}', [EstudianteController::class, 'update'])
            ->name('estudiantes.update');

        Route::delete('/estudiantes/{id}', [EstudianteController::class, 'destroy'])
            ->name('estudiantes.destroy');
        Route::patch('/estudiantes/{id}/activar', [EstudianteController::class, 'activar'])
           ->name('estudiantes.activar');

        // FICHA DEL ESTUDIANTE
        Route::get('/estudiantes/{id}', [EstudianteController::class, 'show'])
            ->name('estudiantes.show');

        // ASIGNAR TARJETA RFID
        Route::post('/estudiantes/{id}/tarjeta', [EstudianteController::class, 'asignarTarjeta'])
            ->name('estudiantes.tarjeta.asignar');

        //CLIENTES

        Route::get('/clientes', [ClienteController::class, 'index'])
            ->name('clientes.index');

        Route::get('/clientes/crear', [ClienteController::class, 'create'])
            ->name('clientes.create');

        Route::post('/clientes', [ClienteController::class, 'store'])
            ->name('clientes.store');

        Route::get('/clientes/{id}/editar', [ClienteController::class, 'edit'])
            ->name('clientes.edit');

        Route::put('/clientes/{id}', [ClienteController::class, 'update'])
            ->name('clientes.update');

        Route::delete('/clientes/{id}', [ClienteController::class, 'destroy'])
            ->name('clientes.destroy');


        //CONDUCTORES

        Route::get('/trabajadores', [TripulanteController::class, 'trabajadores'])
            ->name('trabajadores.index');

        // Niñeras
        Route::get('/tripulantes/crear', [TripulanteController::class, 'create'])
            ->name('tripulantes.create');

        Route::post('/tripulantes', [TripulanteController::class, 'store'])
            ->name('tripulantes.store');

        Route::get('/tripulantes/{id}/editar', [TripulanteController::class, 'edit'])
            ->name('tripulantes.edit');

        Route::put('/tripulantes/{id}', [TripulanteController::class, 'update'])
            ->name('tripulantes.update');

        Route::patch('/tripulantes/{id}/estado', [TripulanteController::class, 'cambiarEstado'])
    ->name('tripulantes.estado');

        Route::get('/conductores', function () {
            return redirect()->route('trabajadores.index');
        })->name('conductores.index');

        Route::get('/conductores/crear', [ConductorController::class, 'create'])
            ->name('conductores.create');

        Route::post('/conductores', [ConductorController::class, 'store'])
            ->name('conductores.store');

        Route::get('/conductores/{id}/editar', [ConductorController::class, 'edit'])
            ->name('conductores.edit');

        Route::put('/conductores/{id}', [ConductorController::class, 'update'])
            ->name('conductores.update');

        Route::delete('/conductores/{id}', [ConductorController::class, 'destroy'])
            ->name('conductores.destroy');

        //BUSES

        Route::get('/buses', [BusController::class, 'index'])
            ->name('buses.index');

        Route::get('/buses/crear', [BusController::class, 'create'])
            ->name('buses.create');

        Route::post('/buses', [BusController::class, 'store'])
            ->name('buses.store');

        Route::get('/buses/modelos/{id}', [BusController::class, 'modelosPorMarca'])
            ->name('buses.modelos');

        Route::get('/buses/{id}/editar', [BusController::class, 'edit'])
            ->name('buses.edit');

        Route::put('/buses/{id}', [BusController::class, 'update'])
            ->name('buses.update');

        Route::delete('/buses/{id}', [BusController::class, 'destroy'])
            ->name('buses.destroy');

        Route::post('/buses/{id}/gps', [BusController::class, 'guardarGps'])
            ->name('buses.gps.store');
        //GPS
        Route::get('/gps', [GpsController::class, 'index'])
            ->name('gps.index');

        Route::post('/gps/ubicacion', [GpsController::class, 'guardarUbicacion'])
            ->name('gps.ubicacion');

        //RUTAS

        Route::get('/rutas', [RutaController::class, 'index'])
            ->name('rutas.index');

        Route::get('/rutas/crear', [RutaController::class, 'create'])
            ->name('rutas.create');

        Route::post('/rutas', [RutaController::class, 'store'])
            ->name('rutas.store');

        Route::get('/rutas/{id}/editar', [RutaController::class, 'edit'])
            ->name('rutas.edit');

        Route::put('/rutas/{id}', [RutaController::class, 'update'])
            ->name('rutas.update');

        Route::delete('/rutas/{id}', [RutaController::class, 'destroy'])
            ->name('rutas.destroy');

            // HORARIOS

        Route::get('/horarios/crear', [HorarioController::class, 'create'])
            ->name('horarios.create');

        Route::post('/horarios', [HorarioController::class, 'store'])
            ->name('horarios.store');

        Route::get('/horarios/{id}/editar', [HorarioController::class, 'edit'])
            ->name('horarios.edit');

        Route::put('/horarios/{id}', [HorarioController::class, 'update'])
            ->name('horarios.update');

        Route::delete('/horarios/{id}', [HorarioController::class, 'destroy'])
            ->name('horarios.destroy');

        // ESCUELAS

        Route::get('/escuelas/crear', [EscuelaController::class, 'create'])
            ->name('escuelas.create');

        Route::post('/escuelas', [EscuelaController::class, 'store'])
            ->name('escuelas.store');

        Route::get('/escuelas/{id}/editar', [EscuelaController::class, 'edit'])
            ->name('escuelas.edit');

        Route::put('/escuelas/{id}', [EscuelaController::class, 'update'])
            ->name('escuelas.update');

        Route::delete('/escuelas/{id}', [EscuelaController::class, 'destroy'])
    ->name('escuelas.destroy');

        //CONTRATOS

        Route::get('/contratos', [ContratoController::class, 'index'])
            ->name('contratos.index');

        Route::get('/contratos/crear', [ContratoController::class, 'create'])
            ->name('contratos.create');

        Route::post('/contratos', [ContratoController::class, 'store'])
            ->name('contratos.store');


        Route::get('/contratos/{id}/detalles', [ContratoController::class, 'detalles'])
            ->name('contratos.detalles');

        Route::post('/contratos/{id}/detalles', [ContratoController::class, 'agregarDetalle'])
            ->name('contratos.detalles.agregar');

        Route::get(
            '/contratos/{id}/detalles/{detalle}/editar',
            [ContratoController::class, 'editDetalle']
        )->name('contratos.detalles.editar');

        Route::put(
            '/contratos/{id}/detalles/{detalle}',
            [ContratoController::class, 'updateDetalle']
        )->name('contratos.detalles.actualizar');

        Route::delete(
            '/contratos/{id}/detalles/{detalle}',
            [ContratoController::class, 'destroyDetalle']
        )->name('contratos.detalles.eliminar');

        //RESERVAS

        Route::get('/reservas', [ReservaController::class, 'index'])
            ->name('reservas.index');

        Route::get('/reservas/crear', [ReservaController::class, 'create'])
            ->name('reservas.create');

        Route::post('/reservas', [ReservaController::class, 'store'])
            ->name('reservas.store');

        Route::get('/reservas/{id}/editar', [ReservaController::class, 'edit'])
            ->name('reservas.edit');

        Route::put('/reservas/{id}', [ReservaController::class, 'update'])
            ->name('reservas.update');

        Route::patch('/reservas/{id}/finalizar', [ReservaController::class, 'cambiarEstado'])
            ->defaults('estado', 2)
            ->name('reservas.finalizar');

        Route::patch('/reservas/{id}/cancelar', [ReservaController::class, 'cambiarEstado'])
            ->defaults('estado', 3)
            ->name('reservas.cancelar');
        // TARIFAS

        Route::get('/tarifas', [TarifaController::class, 'index'])
            ->name('tarifas.index');

        Route::get('/tarifas/crear', [TarifaController::class, 'create'])
            ->name('tarifas.create');

        Route::post('/tarifas', [TarifaController::class, 'store'])
            ->name('tarifas.store');

        Route::get('/tarifas/{id}/editar', [TarifaController::class, 'edit'])
            ->name('tarifas.edit');

        Route::put('/tarifas/{id}', [TarifaController::class, 'update'])
            ->name('tarifas.update');

        Route::delete('/tarifas/{id}', [TarifaController::class, 'destroy'])
            ->name('tarifas.destroy');

        // VIAJES

        Route::get('/viajes/crear', [ViajeController::class, 'create'])
            ->name('viajes.create');

        Route::post('/viajes', [ViajeController::class, 'store'])
            ->name('viajes.store');

        Route::get('/viajes/{id}/editar', [ViajeController::class, 'edit'])
            ->name('viajes.edit');

        Route::put('/viajes/{id}', [ViajeController::class, 'update'])
            ->name('viajes.update');

        Route::get('/viajes/{id}/pasajeros', [ViajeController::class, 'pasajeros'])
            ->name('viajes.pasajeros');
        Route::post('/viajes/{id}/lectura', [ViajeController::class, 'registrarLectura'])
            ->name('viajes.lectura');

        // DOCUMENTOS DEL PERSONAL

        Route::get('/documentos', [DocumentoController::class, 'index'])
            ->name('documentos.index');

        Route::get('/documentos/crear', [DocumentoController::class, 'create'])
            ->name('documentos.create');

        Route::post('/documentos', [DocumentoController::class, 'store'])
            ->name('documentos.store');

        Route::put('/documentos/{id}/aprobar', [DocumentoController::class, 'aprobar'])
            ->name('documentos.aprobar');

        Route::put('/documentos/{id}/rechazar', [DocumentoController::class, 'rechazar'])
            ->name('documentos.rechazar');

        //FOTOGRAFIAS

        Route::get('/fotografias', [FotografiaController::class, 'index'])
            ->name('fotografias.index');

        Route::get('/fotografias/crear', [FotografiaController::class, 'create'])
            ->name('fotografias.create');

        Route::post('/fotografias', [FotografiaController::class, 'store'])
            ->name('fotografias.store');
        Route::get('/fotografias/{id}/ver', [FotografiaController::class, 'ver'])
            ->name('fotografias.ver');

        Route::put('/fotografias/{id}/principal', [FotografiaController::class, 'principal'])
            ->name('fotografias.principal');

        Route::put('/fotografias/{id}/estado', [FotografiaController::class, 'cambiarEstado'])
            ->name('fotografias.estado');

        Route::delete('/fotografias/{id}', [FotografiaController::class, 'destroy'])
            ->name('fotografias.destroy');



        //CONTROL DE USUARIOS
        Route::get('/usuarios', [UsuarioController::class, 'index'])
            ->name('usuarios.index');

        Route::get('/usuarios/crear', [UsuarioController::class, 'create'])
            ->name('usuarios.create');

        Route::post('/usuarios', [UsuarioController::class, 'store'])
            ->name('usuarios.store');

        Route::put('/usuarios/{id}/estado', [UsuarioController::class, 'cambiarEstado'])
            ->name('usuarios.estado');





    });

// Cliente
Route::middleware(['rol:cliente'])
    ->prefix('cliente')
    ->group(function () {

        // Inicio
        Route::get('/inicio', [ClienteController::class, 'inicio'])
            ->name('cliente.inicio');

        // Mis estudiantes
        Route::get('/estudiantes', [ClienteController::class, 'misEstudiantes'])
            ->name('cliente.estudiantes');

        // Detalles de un estudiante
        Route::get('/estudiantes/{id}', [ClienteController::class, 'verEstudiante'])
            ->name('cliente.estudiantes.ver');

        // Mis reservas
        Route::get('/reservas', [ClienteController::class, 'misReservas'])
            ->name('cliente.reservas');

        // Seguimiento de viajes
        Route::get('/viajes', [ClienteController::class, 'misViajes'])
            ->name('cliente.viajes');

        // Mi perfil
        Route::get('/perfil', [ClienteController::class, 'perfil'])
            ->name('cliente.perfil');

        Route::get('/rutas', [ClienteController::class, 'explorarRutas'])
            ->name('cliente.rutas');

        Route::get('/contratos', [ClienteController::class, 'misContratos'])
            ->name('cliente.contratos');
        Route::get('/contratos/{id}', [ClienteController::class, 'verContrato'])
            ->name('cliente.contratos.ver');
        Route::get('/contratos/{id}/agregar-estudiante', [ClienteController::class, 'crearDetalle'])
            ->name('cliente.contratos.detalle.crear');

        Route::post('/contratos/{id}/agregar-estudiante', [ClienteController::class, 'guardarDetalle'])
            ->name('cliente.contratos.detalle.guardar');
        Route::post('/rutas/reservar', [ClienteController::class, 'reservarRuta'])
            ->name('cliente.rutas.reservar');
});

// Conductor
Route::middleware(['rol:conductor'])
    ->prefix('conductor')
    ->group(function () {


        Route::get('/inicio', [ConductorController::class, 'inicio'])
            ->name('conductor.inicio');

        Route::get('/viajes', [ViajeController::class, 'misViajes'])
            ->name('conductor.viajes');


        Route::get('/viajes/{id}/pasajeros', [ViajeController::class, 'misPasajeros'])
           ->name('conductor.viajes.pasajeros');

        Route::post('/viajes/{id}/registrar-lectura', [ViajeController::class, 'registrarLectura'])
            ->name('conductor.viajes.registrarLectura');

            Route::get('/horarios', [ConductorController::class, 'misHorarios'])
            ->name('conductor.horarios');
        Route::post('/viajes/{id}/cambiar-estado', [ViajeController::class, 'cambiarEstado'])
            ->name('conductor.viajes.cambiarEstado');
    });



