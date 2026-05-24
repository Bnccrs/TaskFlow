@php
$cores = [
    1 => '#007bff',
    2 => '#17a2b8',
    3 => '#ffc107',
    4 => '#fd7e14',
    5 => '#dc3545'
];
@endphp

<div class="card">
    <!-- ALTERAÇÃO PRINCIPAL: número de prioridade antes do título -->
    <h5>
        <span class="badge" style="background-color: {{ $cores[$task->prioridade] }}; color: white; margin-right: 10px;">
            {{ $task->prioridade }}
        </span>
        {{ $task->titulo }}
    </h5>

    <small>Excluído em: {{ date('d/m/Y, H:i', strtotime($task->deleted_at)) }}</small>
    <p>{{ $task->observacoes }}</p>
    
    @if($task->due_date)
        <div class="due-date-info">
            <strong>📅 Data de Entrega:</strong> 
            {{ \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') }}
        </div>
    @else
        <div class="due-date-info text-muted">
            <strong>📅 Data de Entrega:</strong> Não definida
        </div>
    @endif
    
    <div class="card-buttons">
        <form action="{{ $restaurarRoute }}" method="POST" style="flex: 1;">
            @csrf @method('PUT')
            <button class="btn btn-warning" type="submit">Restaurar</button>
        </form>
        
        <button class="btn btn-danger" style="flex: 1;" onclick="showConfirmation('delete-{{ $task->id }}')">
            Excluir
        </button>
    </div>

    <div id="confirmation-dialog-delete-{{ $task->id }}" class="confirmation-dialog">
        <p>Tem certeza que deseja excluir permanentemente esta tarefa?</p>
        <div class="confirmation-buttons">
            <form action="{{ $destruirRoute }}" method="POST" style="display: inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Confirmar</button>
            </form>
            <button class="btn btn-secondary" onclick="cancelDelete('delete-{{ $task->id }}')">Cancelar</button>
        </div>
    </div>
</div>