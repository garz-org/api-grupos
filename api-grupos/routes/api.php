<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\GrupoController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\PersonaGrupoController;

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

Route::prefix('roles')->group(function () {
    Route::get('/', [RolController::class, 'listar']);
    Route::get('/{id}', [RolController::class, 'buscar']);

    Route::post('/', [RolController::class, 'alta']);

    Route::put('/{id}', [RolController::class, 'modificar']);
    Route::patch('/{id}', [RolController::class, 'semiModificar']);

    Route::delete('/{id}', [RolController::class, 'baja']);
});

Route::prefix('personaGrupos')->group(function () {
    Route::get('/', [PersonaGrupoController::class, 'listar']);
    Route::get('/{id}', [PersonaGrupoController::class, 'buscar']);
    Route::get('/personas/{id}', [PersonaGrupoController::class, 'buscarGruposDePersona']);
    Route::get('/grupos/{id}', [PersonaGrupoController::class, 'buscarPersonasDeGrupo']);

    Route::post('/', [PersonaGrupoController::class, 'alta']);

    Route::put('/{id}', [PersonaGrupoController::class, 'modificar']);

    Route::delete('/{id}', [PersonaGrupoController::class, 'baja']);
});