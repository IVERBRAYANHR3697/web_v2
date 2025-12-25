<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\API\ParteController;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\EstadoController;
use App\Http\Controllers\Api\ConfigController;

// --------------- Register and Login ----------------//
Route::post('login', [AuthController::class, 'login'])->name('login');

// ------------------ Get Data ----------------------//
Route::middleware('auth:sanctum')->group(function () {
    Route::get('get-user', [AuthController::class, 'userInfo'])->name('get-user');
    Route::post('logout', [AuthController::class, 'logOut'])->name('logout');

    Route::post('/change-password', [AuthController::class, 'changePassword']);





    Route::get('departamentos/{id}/staff', [StaffController::class, 'staffByDepartamento']);

    //guardar parte
    Route::post('partes', [ParteController::class, 'store']);
    Route::put('/partes/{id}', [ParteController::class, 'update']);

    Route::get('/partes', [ParteController::class, 'buscarPorFecha']);
    Route::get('/partes/{parte}/resumen', [ParteController::class, 'resumenPorParteYDepartamento']);

    Route::put('/parte-detalles/actualizar-fechas-masivo', [ParteController::class, 'actualizarFechasMasivo']);

    Route::put('/partes/{id}/approved', [ParteController::class, 'updateApproved']);

    //estados 

    Route::prefix('estados')->group(function () {
        Route::get('/', [EstadoController::class, 'index']);  
        Route::post('/', [EstadoController::class, 'store']); 
        Route::put('/{estado}', [EstadoController::class, 'update']);
    });


    //verificar 
    Route::post('/verificar/{id}', [ParteController::class, 'verificarYGuardarImagen']);

    //partes detallados

    Route::get('/partedetallado/{id}', [ParteController::class, 'showDetallado']);            // GET agrupado

    Route::post('/parte-detallado/{parte}/extras', [ParteController::class, 'storeExtras']);

    /* Route::post('/detalle-extras', [DetalleExtraController::class, 'store']); */

    //configuracion del pdf parte diario
    Route::get('config-departamentos', [ConfigController::class, 'index']);
    Route::put('config-departamentos', [ConfigController::class, 'updateOrCreate']);
    Route::get('/staff-elegibles', [ConfigController::class, 'staffElegibles']);
});
