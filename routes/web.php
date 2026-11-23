<?php

use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\BibliotecariorController;
use App\Http\Controllers\EstudianterController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//rutas publicas
Route::get('/', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');


//protecion rutas

Route::middleware('auth')->group(function () {
    //rutas para atutenticados
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    //rutas para administrador
    Route::middleware('role:administrador')->group(function () {
        Route::get('/admin', [AdministradorController::class, 'panel'])->name('administradors.panel');
    });

    //rutas para bibliotecarios
    Route::middleware('role:bibliotecario')->group(function () {
        Route::resource('libros', LibroController::class);
        Route::get('/biblioteca', [LibroController::class, 'index'])->name('bibliotecarios.panel');
    });
    //rutas estudiante
    Route::middleware('role:estudiante')->group(function () {
        Route::get('/estudiante', [EstudianterController::class, 'index'])->name('estudiantes.panel');
        Route::get('/prestamo/justificante/{id}', [EstudianterController::class, 'justificante'])->name('prestamo.justificante');
    });
});
