<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/mapa-interactivo', function () {
    return view('mapa-interactivo');
})->name('mapa');

Route::get('/especies', function () {
    return view('especies');
})->name('especies');

Route::get('/registro-jornadas', function () {
    return view('jornadas');
})->name('jornadas');

Route::get('/estadisticas', function () {
    return view('estadisticas');
})->name('estadisticas');

Route::get('/mi-perfil', function () {
    return view('perfil');
})->name('perfil');