<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Adiciona a coluna deleted_at se ela não existir
            if (!Schema::hasColumn('tasks', 'deleted_at')) {
                $table->softDeletes();
            }

            // Adiciona índices para melhorar performance
            $table->index(['user_id', 'concluido', 'deleted_at']);
            $table->index(['user_id', 'prioridade', 'deleted_at']);
            $table->index(['user_id', 'due_date', 'deleted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Remove os índices
            $table->dropIndex(['user_id', 'concluido', 'deleted_at']);
            $table->dropIndex(['user_id', 'prioridade', 'deleted_at']);
            $table->dropIndex(['user_id', 'due_date', 'deleted_at']);

            // Remove a coluna deleted_at
            $table->dropSoftDeletes();
        });
    }
};
