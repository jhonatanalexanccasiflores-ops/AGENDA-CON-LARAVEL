<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DireccionController;
use App\Http\Controllers\UsuarioController;

/* REDIRECCIÓN */
Route::get('/', function () {
    return redirect('/login');
});

/* AUTH */
Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/registro', [AuthController::class, 'registerForm']);
Route::post('/registro', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout']);

/* WELCOME (PROTEGIDO + usuario sesión) */
Route::get('/welcome', function () {

    if (!session()->has('usuario')) {
        return redirect('/login');
    }

    return view('welcome', [
        'usuario' => session('usuario')
    ]);

})->name('welcome');

/* AGENDA CRUD */
Route::get('/agenda', [DireccionController::class, 'index'])->name('agenda.index');
Route::get('/agenda/create', [DireccionController::class, 'create'])->name('agenda.create');
Route::post('/agenda', [DireccionController::class, 'store'])->name('agenda.store');
Route::get('/agenda/{id}/edit', [DireccionController::class, 'edit'])->name('agenda.edit');
Route::put('/agenda/{id}', [DireccionController::class, 'update'])->name('agenda.update');
Route::delete('/agenda/{id}', [DireccionController::class, 'destroy'])->name('agenda.destroy');

/* USUARIOS */
Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');