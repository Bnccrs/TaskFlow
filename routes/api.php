<?php

use App\Http\Controllers\AuthAPIController;
use App\Http\Controllers\TaskApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rotas de autenticação
Route::post('login', [AuthAPIController::class, 'login']);
Route::post('logout', [AuthAPIController::class, 'logout'])->middleware('auth:sanctum');
Route::post('atualizarToken', [AuthAPIController::class, 'atualizarToken'])->middleware('auth:sanctum');

// Rotas protegidas para tarefas
Route::middleware('auth:sanctum')->group(function () {
    // CRUD básico de tarefas
    Route::apiResource('tasks', TaskApiController::class);

    // Rotas adicionais para funcionalidades específicas
    Route::patch('tasks/{id}/toggle-complete', [TaskApiController::class, 'toggleComplete']);
    Route::post('tasks/{id}/restore', [TaskApiController::class, 'restore']);
    Route::delete('tasks/{id}/force-delete', [TaskApiController::class, 'forceDestroy']);

    // Rotas para filtros específicos
    Route::get('tasks/priority/{priority}', [TaskApiController::class, 'getByPriority']);
    Route::get('tasks/filter/overdue', [TaskApiController::class, 'getOverdue']);
    Route::get('tasks/filter/due-today', [TaskApiController::class, 'getDueToday']);
});
