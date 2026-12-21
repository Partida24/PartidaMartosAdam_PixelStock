<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProducteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'welcome';
});

Route::get('/hola', function () {
    return 'Hola, PixelStock!';
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');

Route::get('/categories', [CategoriaController::class, 'index'])->name('categories.index');

Route::middleware('auth')->group(function () {
    Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');
    Route::get('/categories', [CategoriaController::class, 'index'])->name('categories.index');
    // ...i la resta de rutes de productes i categories
});

Route::get('/productes/plataforma/{plataforma}', [ProducteController::class, 'index'])->name('productes.plataforma');

Route::get('/productes/categoria/{categoria}', [CategoriaController::class, 'index'])->name('productes.categoria');







