<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FlorController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;

// -----------------------------
// Flores
// -----------------------------
Route::get('/flores', [FlorController::class, 'index']);
Route::get('/flores/{id}', [FlorController::class, 'show']);
Route::post('/flores', [FlorController::class, 'store']);
Route::put('/flores/{id}', [FlorController::class, 'update']);
Route::delete('/flores/{id}', [FlorController::class, 'destroy']);

// -----------------------------
// Clientes
// -----------------------------
Route::get('/clientes', [ClienteController::class, 'index']);
Route::get('/clientes/{id}', [ClienteController::class, 'show']);
Route::post('/clientes', [ClienteController::class, 'store']);
Route::put('/clientes/{id}', [ClienteController::class, 'update']);
Route::delete('/clientes/{id}', [ClienteController::class, 'destroy']);

// -----------------------------
// Pedidos
// -----------------------------
Route::get('/pedidos', [PedidoController::class, 'index']);
Route::get('/pedidos/{id}', [PedidoController::class, 'show']);
Route::post('/pedidos', [PedidoController::class, 'store']);
Route::put('/pedidos/{id}', [PedidoController::class, 'update']);
Route::delete('/pedidos/{id}', [PedidoController::class, 'destroy']);
