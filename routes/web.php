<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuariosController;

Route::get('/', function () {
    return view('welcome');
});





Route::get('Registro', [UsuariosController::class, 'mostrarRegistro'])->name('mostrar-registro');
Route::post('Registro', [UsuariosController::class, 'hacerRegistro'])->name('hacer-registro');