<?php

use App\Http\Controllers\Backend\CapacitacionesController;
use App\Http\Controllers\Backend\AsistenciaQrController;
use App\Http\Controllers\Backend\EmpresasController;
use App\Http\Controllers\Backend\ReportesController;
use App\Http\Controllers\Backend\SeguimientoCapacitacionesController;
use App\Http\Controllers\Backend\ResultadosCapacitacionesController;
use App\Http\Controllers\BackendFuncionario\NotificacionesController;
use App\Http\Controllers\Backend\FuncionariosController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController as FrontEndHomeController;
use App\Http\Controllers\Backend\HomeController as BackEndHomeController;
use App\Http\Controllers\Backend\PostulacionEnCurso;
use App\Http\Controllers\Backend\PostulacionFinalizada;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\BackendFuncionario\HomeControllerFunc;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;

Auth::routes(['register' => false]);

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [BackEndHomeController::class, 'index'])->name('dashboard');

    Route::get('/reportes', [ReportesController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/exportar', [ReportesController::class, 'exportar'])->name('reportes.exportar');

    // Users
    Route::get('/users', fn () => redirect()->route('funcionarios.index'))->name('users.index');
    // El alta de cuentas se realiza exclusivamente desde Gestión de funcionarios.

    // Funcionarios
    Route::get('/funcionarios', [FuncionariosController::class, 'index'])->name('funcionarios.index');
    Route::post('/funcionarios', [FuncionariosController::class, 'store'])->name('funcionarios.store');
    Route::get('/funcionarios/{funcionario}/editar', [FuncionariosController::class, 'edit'])->name('funcionarios.edit');
    Route::put('/funcionarios/{funcionario}', [FuncionariosController::class, 'update'])->name('funcionarios.update');
    Route::patch('/funcionarios/{funcionario}/estado', [FuncionariosController::class, 'cambiarEstado'])->name('funcionarios.estado');

    // Empresas Capacitadoras
    Route::get('/empresas-capacitadoras', [EmpresasController::class, 'index'])->name('empresas-capacitadoras.index');
    Route::post('/empresas-capacitadoras', [EmpresasController::class, 'store'])->name('empresas-capacitadoras.store');
    Route::get('/empresas-capacitadoras/{empresa}/editar', [EmpresasController::class, 'edit'])->name('empresas-capacitadoras.edit');
    Route::put('/empresas-capacitadoras/{empresa}', [EmpresasController::class, 'update'])->name('empresas-capacitadoras.update');
    Route::patch('/empresas-capacitadoras/{empresa}/estado', [EmpresasController::class, 'cambiarEstado'])->name('empresas-capacitadoras.estado');

    // Código QR único por capacitación, visible solo para el administrador.
    Route::get('/capacitaciones/{capacitacion}/qr-asistencia', [AsistenciaQrController::class, 'mostrar'])->name('admin.capacitaciones.qr');
    Route::post('/capacitaciones/{capacitacion}/qr-asistencia/renovar', [AsistenciaQrController::class, 'renovar'])->name('admin.capacitaciones.qr.renovar');

    // Registro de asistencia, resultados y certificados
    Route::get('/resultados', [ResultadosCapacitacionesController::class, 'index'])->name('resultados.index');
    Route::get('/resultados/{capacitacion}', [ResultadosCapacitacionesController::class, 'participantes'])->name('resultados.participantes');
    Route::get('/resultados/{capacitacion}/exportar', [ResultadosCapacitacionesController::class, 'exportar'])->name('resultados.exportar');
    Route::put('/resultados/{capacitacion}/postulacion/{postulacion}', [ResultadosCapacitacionesController::class, 'guardar'])->name('resultados.guardar');

    // Postulaciones en curso
    Route::get('/postulacionesEnCurso', [PostulacionEnCurso::class, 'index'])->name('postulacionesEnCurso.index');
    Route::get('/verPostulaciones', [PostulacionEnCurso::class, 'verPostulaciones'])->name('verPostulaciones');
    Route::post('/postulaciones/{postulacion}/resolver', [PostulacionEnCurso::class, 'resolver'])->name('postulaciones.resolver');

    //Postulaciones finalizadas
    Route::get('/postulacionesFinalizadas', [PostulacionFinalizada::class, 'index'])->name('postulacionesFinalizadas.index');

    Route::patch('/capacitaciones/{capacitacion}/seguimiento', [SeguimientoCapacitacionesController::class, 'actualizar'])->name('capacitaciones.seguimiento');

    //Capacitaciones
    Route::get('/capacitaciones', [CapacitacionesController::class, 'index'])->name('capacitaciones.index');
    Route::post('/capacitaciones/store', [CapacitacionesController::class, 'store'])->name('capacitaciones.store');
    Route::get('/capacitaciones/edit/{id}', [CapacitacionesController::class, 'edit'])->name('capacitaciones.edit');
    Route::post('/capacitaciones/update/{id}', [CapacitacionesController::class, 'update'])->name('capacitaciones.update');

});

Route::middleware(['auth', 'role:funcionario'])->prefix('funcionario')->group(function () {

    Route::get('/notificaciones', [NotificacionesController::class, 'index'])->name('funcionario.notificaciones');
    Route::get('/notificaciones/resumen', [NotificacionesController::class, 'resumen'])->name('funcionario.notificaciones.resumen');
    Route::patch('/notificaciones/{id}/leer', [NotificacionesController::class, 'leer'])->name('funcionario.notificaciones.leer');

    // Acceso del escáner QR: mantiene la URL de destino tras iniciar sesión.
    Route::get('/asistencia/{capacitacion}/{token}', [AsistenciaQrController::class, 'confirmar'])->name('asistencia.qr.acceso');
    Route::post('/asistencia/{capacitacion}/{token}', [AsistenciaQrController::class, 'registrar'])->name('asistencia.qr.registrar')->middleware('throttle:10,1');

    //pantalla de inicio a usuario funcionario
    Route::get('/', [HomeControllerFunc::class, 'index'])->name('funcionario.dashboard');
    Route::get('/cursos', [HomeControllerFunc::class, 'cursosPostulados'])->name('cursos.postulados');
    Route::get('/cursos/{id}', [HomeControllerFunc::class, 'show'])->name('cursos.show');
    Route::get('/cursos/inscribirse/{id}', [HomeControllerFunc::class, 'inscribirse'])->name('capacitacion.postular');
    Route::post('/cursos/inscribirse', [HomeControllerFunc::class, 'store'])->name('capacitacion.postular.confirmar');
    Route::get('/disponibles', [HomeControllerFunc::class, 'cursosDisponibles'])->name('cursos.disponibles');
    Route::get('/finalizadas', [HomeControllerFunc::class, 'cursosFinalizados'])->name('cursos.finalizados');


});

Route::middleware('auth')->get('/documentos-capacitacion/{capacitacion}/{tipo}', [CapacitacionesController::class, 'documento'])->name('capacitaciones.documento');

Route::middleware('auth')->get('/certificados/{postulacion}', [ResultadosCapacitacionesController::class, 'certificado'])->name('certificados.descargar');

Route::get('/', [FrontEndHomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:admin'])->get('/datatables', function () {
    return view('pages.datatables');
});
