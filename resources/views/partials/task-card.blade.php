@php
$cores = [
    1 => '#007bff',
    2 => '#17a2b8',
    3 => '#ffc107',
    4 => '#fd7e14',
    5 => '#dc3545'
];
@endphp

<div class="card" id="task-{{ $task->id }}">
    <!-- ALTERAÇÃO PRINCIPAL: número de prioridade antes do título -->
    <h5>
        <span class="badge" style="background-color: {{ $cores[$task->prioridade] }}; color: white; margin-right: 10px;">
            {{ $task->prioridade }}
        </span>
        {{ $task->titulo }}
    </h5>

    <small>{{ $isCompleted ? date('d/m/Y, H:i', strtotime($task->data_conclusao)) : $task->created_at->format('d/m/Y, H:i') }}</small>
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
        <form action="{{ $concluirRoute }}" method="POST" style="flex: 1;">
            @csrf @method('PUT')
            <button class="btn {{ $isCompleted ? 'btn-info' : 'btn-success' }}" type="submit">
                {{ $isCompleted ? 'Desconcluir' : 'Concluir' }}
            </button>
        </form>
        
        <button class="btn btn-danger" style="flex: 1;" onclick="showConfirmation('{{ $task->id }}')">
            Deletar
        </button>
        
        <button class="btn btn-warning" style="flex: 1;" onclick="toggleEditForm('{{ $task->id }}')">
            Editar
        </button>
    </div>

    <div id="confirmation-dialog-{{ $task->id }}" class="confirmation-dialog">
        <p>Tem certeza que deseja deletar esta tarefa?</p>
        <div class="confirmation-buttons">
            <form action="{{ $deletarRoute }}" method="POST" style="display: inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Confirmar</button>
            </form>
            <button class="btn btn-secondary" onclick="cancelDelete('{{ $task->id }}')">Cancelar</button>
        </div>
    </div>

    <div id="edit-form-{{ $task->id }}" class="edit-form">
        <form action="{{ $atualizarRoute }}" method="POST">
            @csrf @method('PUT')
            <div class="form-section">
                <label for="edit-titulo-{{ $task->id }}">Título</label>
                <input type="text" id="edit-titulo-{{ $task->id }}" class="form-control" 
                       name="titulo" value="{{ $task->titulo }}" required>
            </div>

            <div class="form-section">
                <label for="edit-observacoes-{{ $task->id }}">Observações</label>
                <textarea name="observacoes" id="edit-observacoes-{{ $task->id }}" 
                          class="form-control" style="height: 100px" required>{{ $task->observacoes }}</textarea>
            </div>

            <div class="form-section">
                <label>Prioridade <span class="text-danger">*</span></label>
                @for ($i = 1; $i <= 5; $i++)
                    <div class="form-check" style="display:flex; align-items:center; gap: 0.5rem;">
                        <input type="radio" name="prioridade" 
                               id="edit-prioridade{{ $i }}-{{ $task->id }}" 
                               class="form-check-input" value="{{ $i }}" 
                               required {{ $task->prioridade == $i ? 'checked' : '' }}>
                        <span style="width: 14px; height: 14px; border-radius: 50%; 
                                    background-color: {{ $cores[$i] }}; display: inline-block;"></span>
                        <label for="edit-prioridade{{ $i }}-{{ $task->id }}" 
                               class="form-check-label" style="margin: 0;">{{ $i }}</label>
                    </div>
                @endfor
            </div>

            <div class="form-section">
                <label for="edit-due_date-{{ $task->id }}">Data de Entrega:</label>
                <input type="date" name="due_date" id="edit-due_date-{{ $task->id }}" 
                       class="form-control" 
                       value="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '' }}">
                @error('due_date')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-check form-section">
                <input type="checkbox" id="edit-concluido-{{ $task->id }}" 
                       name="concluido" value="1" {{ $isCompleted ? 'checked' : '' }}>
                <label style="margin-left: 14px" for="edit-concluido-{{ $task->id }}">Tarefa concluída</label>
            </div>

            <div class="form-section">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <button type="button" class="btn btn-secondary" onclick="toggleEditForm('{{ $task->id }}')">Cancelar</button>
            </div>
        </form>
    </div>
</div>