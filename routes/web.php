<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AyudaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RecuperarPasswordController;


Route::get('/', function () {
    return view('welcome');
});

Route::get(
    '/dashboard',
    [DashboardController::class, 'index']
)->middleware([
    'auth',
    'verified'
])->name('dashboard');

Route::get(
    '/recuperar-password',
    [RecuperarPasswordController::class,
    'formulario']
)->name('password.recuperar');

Route::post(
    '/recuperar-password',
    [RecuperarPasswordController::class,
    'verificar']
)->name('password.verificar');

Route::middleware('auth')->group(function () {

    Route::resource(
        'categorias',
        CategoriaController::class
    );
    Route::resource(
    'contactos',
    ContactoController::class
);


Route::middleware('admin')
->group(function () {

    Route::get(
        '/usuarios',
        [UsuarioController::class,
        'index']
    )->name('usuarios.index');

    Route::get(
        '/usuarios/{id}/edit',
        [UsuarioController::class,
        'edit']
    )->name('usuarios.edit');

    Route::put(
        '/usuarios/{id}',
        [UsuarioController::class,
        'update']
    )->name('usuarios.update');
    Route::put(
        '/usuarios/{id}/toggle',
        [UsuarioController::class,
        'toggle']
    )->name('usuarios.toggle');
});

Route::get(
    '/acerca-de',
    [AyudaController::class, 'acercaDe']
)->name('acerca');

Route::get(
    '/contactos-papelera',
    [ContactoController::class, 'papelera']
)->name('contactos.papelera');

Route::put(
    '/contactos-restaurar/{id}',
    [ContactoController::class, 'restaurar']
)->name('contactos.restaurar');

Route::get(
    '/modo-oscuro',
    [ProfileController::class, 'toggleDarkMode']
)->name('modo.oscuro');

Route::delete(
    '/contactos-eliminar/{id}',
    [ContactoController::class, 'eliminarDefinitivo']
)->name('contactos.eliminarDefinitivo');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


require __DIR__.'/auth.php';