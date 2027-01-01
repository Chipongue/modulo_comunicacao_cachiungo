<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\ComunicadoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MensagemController;

Route::get('/', function () {
    return redirect()->route('comunicados.index');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    // SÓ ADMIN - Gestão total (registado antes de comunicados/{comunicado} para não conflitar com /comunicados/create)
    Route::middleware(['admin'])->group(function () {
        Route::resource('categorias', CategoriaController::class);
        Route::resource('departamentos', DepartamentoController::class);
        // Admin pode criar/editar/apagar comunicados
        Route::resource('comunicados', ComunicadoController::class)->except(['index', 'show']);
    });

    // Comunicados - Qualquer utilizador logado pode VER
    Route::resource('comunicados', ComunicadoController::class)->only(['index', 'show']);
    Route::get('comunicados/{comunicado}/anexos/{anexo}/download', [ComunicadoController::class, 'downloadAnexo'])
        ->name('comunicados.anexos.download');
    Route::post('comunicados/{comunicado}/marcar-como-lido', [ComunicadoController::class, 'marcarComoLido'])
        ->name('comunicados.marcar-como-lido');

    // Linha Directa (Mensagens)
    Route::get('mensagens', [MensagemController::class, 'index'])->name('mensagens.index');
    Route::get('mensagens/{mensagem}', [MensagemController::class, 'show'])->name('mensagens.show');
    Route::post('mensagens', [MensagemController::class, 'store'])
        ->middleware('throttle:10,1') // Anti-spam: máx 10 mensagens por minuto
        ->name('mensagens.store');
});