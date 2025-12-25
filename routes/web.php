<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\ParteController;
use App\Http\Controllers\Web\StaffController;
use App\Http\Controllers\Web\SeccionController;
use App\Http\Controllers\Web\ReporteController;
use App\Http\Controllers\Web\ConfigController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\DepartamentoController;
use App\Http\Controllers\Web\EspecialidadController;
use App\Http\Controllers\Web\ArmaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Gestión de Usuarios
    |--------------------------------------------------------------------------
    */
    // Vista principal de usuarios (si se necesita vista específica)
    Route::get('/users', function () {
        return view('users.index');
    });

    // CRUD completo de usuarios
    Route::resource('users', UserController::class);

    // Reset de contraseña
    Route::put('users/{id}/reset-password', [UserController::class, 'resetPassword'])
        ->name('users.reset-password');

    /*
    |--------------------------------------------------------------------------
    | Staff / Oficiales por Departamento
    |--------------------------------------------------------------------------
    */
    Route::prefix('departamento')->group(function () {

        // Listar oficiales de un departamento
        Route::get('{departamento}/oficiales', [StaffController::class, 'oficiales'])
            ->name('departamento.oficiales');

        // Crear oficial dentro de un departamento
        Route::get('{departamento}/create-oficial', [StaffController::class, 'create'])
            ->name('departamento.create');

        // Editar oficial de un departamento
        Route::get('{departamento}/oficial/{id}/editar', [StaffController::class, 'edit'])
            ->name('departamento.edit');

        // Guardar, actualizar y eliminar oficiales
        Route::post('oficiales', [StaffController::class, 'store'])->name('departamento.store');
        Route::put('oficiales/{id}', [StaffController::class, 'update'])->name('departamento.update');
        Route::delete('oficiales/{id}', [StaffController::class, 'destroy'])->name('departamento.destroy');
    });

    // Crear oficial de forma global (fuera de un departamento)
    Route::get('/create-oficial', [StaffController::class, 'create'])
        ->name('oficial.create');

    /*
    |--------------------------------------------------------------------------
    | Partes
    |--------------------------------------------------------------------------
    */
    // Búsqueda de partes por fecha
    Route::get('/partes/fecha', [ParteController::class, 'buscarPorFecha'])
        ->name('partes.buscarPorFecha');

    // Reporte PDF por parte y departamento
    Route::get('/reportes/resumen-parte-departamento/{parteId}', [ParteController::class, 'resumenPorParteYDepartamento'])
        ->name('reportes.resumen.parte.departamento');
    


    // Reporte PDF por parte detallado
    Route::get('/partedetallado/{id}/pdf', [ParteController::class, 'showDetallado'])
     ->name('partedetallado.pdf');


    //Reporte PDF por parte general
    Route::get('/parte-general/{fecha}', [DashboardController::class, 'resumenGeneralPorFecha']);


    /*
    |--------------------------------------------------------------------------
    | Configuración de Departamentos
    |--------------------------------------------------------------------------
    */
    Route::prefix('config-departamentos')->group(function () {
        Route::get('/', [ConfigController::class, 'index'])->name('config.index');
        Route::post('/store', [ConfigController::class, 'store'])->name('config.store');
        Route::get('/{departamento}', [ConfigController::class, 'show'])->name('config.show');

        
        Route::get('/config-departamentos/staff-elegibles', [
            \App\Http\Controllers\Web\ConfigController::class,
            'staffElegibles'
        ])->name('config.staffElegibles');



    });

    

    /*
    |--------------------------------------------------------------------------
    | Reportes para Charts
    |--------------------------------------------------------------------------
    */
    Route::prefix('reportes')->group(function () {
        Route::get('/{departamento}', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/{departamento}/data', [ReporteController::class, 'data'])->name('reportes.data');
    });

    Route::get('/dashboard/config', [DashboardController::class, 'showConfig'])
        ->name('dashboard.config.show');

    Route::put('/dashboard/config', [DashboardController::class, 'updateConfig'])
        ->name('dashboard.config.update');

    /*
    |--------------------------------------------------------------------------
    | especialidades
    |--------------------------------------------------------------------------
    */

    Route::get('/especialidades', [EspecialidadController::class, 'index'])->name('especialidades.index');
    Route::post('/especialidades', [EspecialidadController::class, 'store'])->name('especialidades.store');
    Route::put('/especialidades/{especialidad}', [EspecialidadController::class, 'update'])->name('especialidades.update');

    /*
    |--------------------------------------------------------------------------
    | armas
    |--------------------------------------------------------------------------
    */

    Route::get('/armas', [ArmaController::class, 'index'])->name('armas.index');
    Route::post('/armas', [ArmaController::class, 'store'])->name('armas.store');
    Route::put('/armas/{arma}', [ArmaController::class, 'update'])->name('armas.update');



    //departamentos
    Route::resource('departamentos', DepartamentoController::class)->except(['destroy', 'show']);

    //secciones
    
    Route::get('departamentos/{departamento}/secciones', [SeccionController::class, 'index'])
        ->name('departamentos.secciones.index');

    Route::post('departamentos/{departamento}/secciones', [SeccionController::class, 'store'])
        ->name('departamentos.secciones.store');

    Route::put('secciones/{seccion}', [SeccionController::class, 'update'])
        ->name('secciones.update');

});


