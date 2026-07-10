<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GraficoController;
use App\Http\Controllers\OrcamentoController;
use App\Http\Controllers\OrgaoController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/dashboard', DashboardController::class);
Route::get('/orgaos', [OrgaoController::class, 'index']);
Route::get('/orcamentos', [OrcamentoController::class, 'index']);
Route::get('/orcamentos/{orcamento}', [OrcamentoController::class, 'show']);
Route::get('/contratos', [ContratoController::class, 'index']);
Route::get('/graficos', GraficoController::class);

Route::patch('/orcamentos/{orcamento}/revisao', [OrcamentoController::class, 'revisar'])->middleware('jwt');
