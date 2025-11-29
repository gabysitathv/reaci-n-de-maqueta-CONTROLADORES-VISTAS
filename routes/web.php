<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaquetaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/maqueta', function () {
    return view('maqueta');
});

Route::get('/practica-controlador', [MaquetaController::class, 'mostrar']);