<?php

use Illuminate\Support\Facades\Route;

Route::get('/bloqueado', function () {
    $negocio = \App\Models\Negocio::first();
    return view('bloqueado', compact('negocio'));
})->name('bloqueado');

Route::get('/', [App\Http\Controllers\MenuController::class, 'home']);

Route::get('/ordenar', [App\Http\Controllers\MenuController::class, 'ordenar'])->name('ordenar');
Route::post('/ordenar', [App\Http\Controllers\MenuController::class, 'guardarOrden'])->name('ordenar.guardar');
