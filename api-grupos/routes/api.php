<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\GrupoController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('grupos')->group(function () {
    Route::get('/', [GrupoController::class, 'listar']);
    Route::get('/{id}', [GrupoController::class, 'buscar']);

    Route::post('/', [GrupoController::class, 'alta']);

    Route::put('/{id}', [GrupoController::class, 'modificar']);
    Route::patch('/{id}', [GrupoController::class, 'semiModificar']);

    Route::delete('/{id}', [GrupoController::class, 'baja']);
});