<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\OperacaoController;
use App\Http\Controllers\RelatorioController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function() {
    Route::get('/', fn() => redirect()->route('operacoes.index'));

    Route::get('/operacoes', [OperacaoController::class, 'index'])->name('operacoes.index');
    Route::get('/operacoes/{operacao}', [OperacaoController::class, 'show'])->name('operacoes.show');
    Route::post('/operacoes/{operacao}/status', [OperacaoController::class, 'updateStatus'])->name('operacoes.status');

    Route::get('/import', [ImportController::class, 'showForm'])->name('import.form');
    Route::post('/import', [ImportController::class, 'upload'])->name('import.upload');

    Route::get('/relatorio', [RelatorioController::class, 'index'])->name('relatorio.index');
    Route::get('/relatorio/export', [RelatorioController::class, 'export'])->name('relatorio.export');
});
