<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'welcome';
});

Route::get('/hola', function () {
    return 'Hola, PixelStock!';
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/productes', [\App\Http\Controllers\ProducteController::class, 'index'])->name('productes.index');

Route::get('/productes/plataforma/{plataforma}', [\App\Http\Controllers\ProducteController::class, 'index'])->name('productes.index');
