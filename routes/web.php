<?php

use App\Http\Controllers\ArchivoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

// Ruta raíz
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Dashboard
Route::get('/home', [HomeController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');

// =========================
// SOLO ADMINISTRADOR
// =========================
Route::middleware(['auth', 'admin'])->group(function () {

    Route::resource('usuarios', UserController::class);

    Route::put('/usuarios/{usuario}/permissions', [UserController::class, 'updatePermissions'])
        ->name('usuarios.updatePermissions');

    Route::resource('rolesadministrativos', \App\Http\Controllers\RolesadministrativosController::class);

    Route::get('/correos', [App\Http\Controllers\CorreoController::class, 'index'])
    ->name('correos.index');
    Route::post('/correos', [App\Http\Controllers\CorreoController::class, 'send'])
    ->name('correos.send');

});

// =========================
// CUALQUIER USUARIO AUTENTICADO
// =========================
Route::middleware(['auth'])->group(function () {

    Route::resource('aprendices',      \App\Http\Controllers\AprendicesController::class);
    Route::resource('centros',         \App\Http\Controllers\CentrodeformacionController::class);
    Route::resource('enteconformador', \App\Http\Controllers\EnteconformadorController::class);
    Route::resource('eps',             \App\Http\Controllers\EpsController::class);
    Route::resource('Fichas',          \App\Http\Controllers\FichasdecaracterizacionController::class);
    Route::resource('instructores',    \App\Http\Controllers\InstructoresController::class);
    Route::resource('programas',       \App\Http\Controllers\ProgramasdeformacionController::class);
    Route::resource('regionales',      \App\Http\Controllers\RegionalesController::class);
    Route::resource('tiposdocumento',  \App\Http\Controllers\TiposdocumentoController::class);

    Route::resource('archivos', ArchivoController::class)->except(['show', 'edit', 'update']);
    Route::get('archivos/{id}/download', [ArchivoController::class, 'download'])
        ->name('archivos.download');
});

Route::middleware(['auth', 'admin'])->group(function () {

    Route::resource('usuarios', UserController::class);

    // ← agregar estas dos rutas
    Route::get('/usuarios/{usuario}/permisos', [UserController::class, 'permisos'])
        ->name('usuarios.permisos');
    Route::put('/usuarios/{usuario}/permissions', [UserController::class, 'updatePermissions'])
        ->name('usuarios.updatePermissions');

    // Permisos por rol
    Route::get('/roles/{rol}/permisos', [UserController::class, 'permisosRol'])
        ->name('roles.permisos');
    Route::put('/roles/{rol}/permisos', [UserController::class, 'updatePermisosRol'])
        ->name('roles.updatePermisos');

    Route::resource('rolesadministrativos', \App\Http\Controllers\RolesadministrativosController::class);
});