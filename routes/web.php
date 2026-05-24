<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::put('/atualizar/{id}', [TaskController::class, 'atualizar']);
Route::post('/tokens/create', function (Request $request) {
    $token = $request->user()->createToken($request->token_name);
 
    return ['token' => $token->plainTextToken];
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Rota principal que mostra o formulário
    Route::get('/', [TaskController::class, 'paginaPrincipal'])->name('home');
    
    // Rota nomeada para o formulário de inserção
    Route::get('/inserir', [TaskController::class, 'paginaPrincipal'])->name('inserir');
    
    // Rota para processar o formulário
    Route::post('/inserir', [TaskController::class, 'store']);
    
    // Outras rotas...
    Route::put('/concluir/{id}', [TaskController::class, 'concluir']);
    Route::put('/desconcluir/{id}', [TaskController::class, 'desconcluir']);
    Route::delete('/deletar/{id}', [TaskController::class, 'deletar']);
    Route::put('restaurar/{id}', [TaskController::class, 'restaurar']);
    Route::delete('destruir/{id}', [TaskController::class, 'destruir']);
});