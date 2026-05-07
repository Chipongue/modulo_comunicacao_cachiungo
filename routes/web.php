<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\ComunicadoController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([])->group(function () {
    
    // Gestão de Categorias
    Route::resource('categorias', CategoriaController::class);
    
    // Gestão de Departamentos
    Route::resource('departamentos', DepartamentoController::class);
    
    // Gestão de Comunicados e Leituras
    Route::resource('comunicados', ComunicadoController::class);
    Route::get('comunicados/{comunicado}/anexos/{anexo}/download', [ComunicadoController::class, 'downloadAnexo'])->name('comunicados.anexos.download');

});
