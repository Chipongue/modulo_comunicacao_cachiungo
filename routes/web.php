<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\ComunicadoController;

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('comunicados.index');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    
    // Gestão de Categorias
    Route::resource('categorias', CategoriaController::class);
    
    // Gestão de Departamentos
    Route::resource('departamentos', DepartamentoController::class);
    
    // Gestão de Comunicados e Leituras
    Route::resource('comunicados', ComunicadoController::class);
    Route::get('comunicados/{comunicado}/anexos/{anexo}/download', [ComunicadoController::class, 'downloadAnexo'])->name('comunicados.anexos.download');

});
