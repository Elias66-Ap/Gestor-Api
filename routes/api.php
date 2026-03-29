<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComprasController;
use App\Http\Controllers\ItemsController;
use App\Http\Controllers\GastosController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ClienteController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function (){
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::resource('compras', ComprasController::class);
    Route::resource('items', ItemsController::class);
    Route::resource('gastos', GastosController::class);
    Route::resource('usuarios', UsuarioController::class);
    Route::resource('clientes', ClienteController::class);
    Route::get('/user', function (Request $request) {
        return $request->user(); // Esto devuelve el ID, nombre, email, etc.
    });
});
