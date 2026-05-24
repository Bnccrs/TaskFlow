<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'titulo',
        'observacoes',
        'prioridade',
        'concluido',
        'due_date',
        'data_conclusao',
        'user_id',
    ];

    protected $casts = [
        'concluido' => 'boolean',
        'due_date' => 'date',
        'data_conclusao' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $dates = [
        'due_date',
        'data_conclusao',
        'deleted_at',
    ];

    /**
     * Relacionamento com o usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor para texto da prioridade
     */
    public function getPrioridadeTextAttribute()
    {
        $priorities = [
            1 => 'Muito Baixa',
            2 => 'Baixa',
            3 => 'Média',
            4 => 'Alta',
            5 => 'Muito Alta',
        ];

        return $priorities[$this->prioridade] ?? 'Normal';
    }

    /**
     * Accessor para cor da prioridade
     */
    public function getPrioridadeColorAttribute()
    {
        $colors = [
            1 => '#2196F3', // Blue
            2 => '#00BCD4', // Cyan
            3 => '#FFEB3B', // Yellow
            4 => '#FF9800', // Orange
            5 => '#F44336', // Red
        ];

        return $colors[$this->prioridade] ?? '#2196F3';
    }

    /**
     * Accessor para data formatada
     */
    public function getFormattedDueDateAttribute()
    {
        if (!$this->due_date) {
            return 'Sem prazo';
        }

        return $this->due_date->format('d/m/Y');
    }

    /**
     * Accessor para status da tarefa
     */
    public function getStatusAttribute()
    {
        if ($this->concluido) {
            return 'Concluída';
        }

        if ($this->due_date && $this->due_date->isPast()) {
            return 'Atrasada';
        }

        if ($this->due_date && $this->due_date->isToday()) {
            return 'Vence hoje';
        }

        return 'Pendente';
    }

    /**
     * Accessor para verificar se está atrasada
     */
    public function getIsOverdueAttribute()
    {
        return !$this->concluido &&
            $this->due_date &&
            $this->due_date->isPast();
    }

    /**
     * Accessor para verificar se vence hoje
     */
    public function getIsDueTodayAttribute()
    {
        return !$this->concluido &&
            $this->due_date &&
            $this->due_date->isToday();
    }

    /**
     * Scope para tarefas pendentes
     */
    public function scopePending($query)
    {
        return $query->where('concluido', false);
    }

    /**
     * Scope para tarefas concluídas
     */
    public function scopeCompleted($query)
    {
        return $query->where('concluido', true);
    }

    /**
     * Scope para tarefas por prioridade
     */
    public function scopeByPriority($query, $priority)
    {
        return $query->where('prioridade', $priority);
    }

    /**
     * Scope para tarefas atrasadas
     */
    public function scopeOverdue($query)
    {
        return $query->where('concluido', false)
            ->where('due_date', '<', now()->toDateString());
    }

    /**
     * Scope para tarefas que vencem hoje
     */
    public function scopeDueToday($query)
    {
        return $query->where('concluido', false)
            ->whereDate('due_date', now()->toDateString());
    }

    /**
     * Scope para tarefas do usuário
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope para ordenação padrão
     */
    public function scopeDefaultOrder($query)
    {
        return $query->orderBy('prioridade', 'desc')
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_date', 'asc');
    }
}
