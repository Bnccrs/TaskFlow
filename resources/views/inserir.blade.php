    <x-app-layout>
        <div class="pt-5">
            <div class=" mx-auto max-w-1/9 sm:px-6 lg:px-8">
                <div class="main-content">
                    <div class="container w-2/3">
                        <ul class="nav">
                            <li class="nav-item"><button class="active" data-target="insert">Inserir tarefa</button></li>
                            <li class="nav-item"><button data-target="undone">Não concluídas</button></li>
                            <li class="nav-item"><button data-target="done">Concluídas</button></li>
                            <li class="nav-item"><button data-target="deleted">Deletadas</button></li>
                        </ul>

                        <div class="tab-content">
                            <!-- Aba de Inserção -->
                            <div id="insert" class="active">
                                <form action="/inserir" method="post">
                                    @csrf
                                    <div class="form-section">
                                        <label for="titulo">Título da tarefa</label>
                                        <input type="text" id="titulo" class="form-control" name="titulo" placeholder="Título" required>
                                    </div>
                                    <div class="form-section">
                                        <label for="observacoes">Observações</label>
                                        <textarea name="observacoes" id="observacoes" class="form-control" style="height: 100px" required></textarea>
                                    </div>
                                    <div class="form-section">
                                        <label>Prioridade <span class="text-danger"></span></label>
                                        @php $cores = [1=>'#007bff',2=>'#17a2b8',3=>'#ffc107',4=>'#fd7e14',5=>'#dc3545']; @endphp
                                        @for ($i = 1; $i <= 5; $i++)
                                            <div class="form-check" style="display:flex; align-items:center; gap: 0.5rem;">
                                                <input type="radio" name="prioridade" id="prioridade{{ $i }}"
                                                    class="form-check-input" value="{{ $i }}"
                                                    required {{ $i == 5 ? 'checked' : '' }}>
                                                <span style="width: 14px; height: 14px; border-radius: 50%; background-color: {{ $cores[$i] }}; display: inline-block;"></span>
                                                <label for="prioridade{{ $i }}" class="form-check-label" style="margin: 0;">{{ $i }}</label>
                                            </div>
                                        @endfor
                                    </div>
                                    <!-- Campo de Data de Entrega Adicionado -->
                                    <div class="form-section">
                                        <label for="due_date">Data de Entrega:</label>
                                        <input type="date" name="due_date" id="due_date" 
                                               class="form-control" 
                                               value="{{ old('due_date') }}">
                                        @error('due_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-check form-section">
                                        <input type="checkbox" id="concluido" name="concluido" value="1">
                                        <label style="margin-left: 14px" for="concluido">Marcar tarefa como já concluída</label>
                                    </div>
                                    <div class="form-section">
                                        <button type="submit" class="btn btn-warning">Cadastrar tarefa</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Aba de Tarefas Não Concluídas -->
                            <div id="undone">
                                @if ($tasks->isNotEmpty())
                                    <div class="row">
                                        @foreach ($tasks as $task)
                                            @include('partials.task-card', [
                                                'task' => $task,
                                                'concluirRoute' => '/concluir/'.$task->id,
                                                'deletarRoute' => '/deletar/'.$task->id,
                                                'atualizarRoute' => '/atualizar/'.$task->id,
                                                'isCompleted' => false
                                            ])
                                        @endforeach
                                    </div>
                                @else
                                    <div class="alert">Não há nenhuma tarefa não concluída no momento!</div>
                                @endif
                            </div>

                            <!-- Aba de Tarefas Concluídas -->
                            <div id="done">
                                @if ($completedTasks->isNotEmpty())
                                    <div class="row">
                                        @foreach ($completedTasks as $task)
                                            @include('partials.task-card', [
                                                'task' => $task,
                                                'concluirRoute' => '/desconcluir/'.$task->id,
                                                'deletarRoute' => '/deletar/'.$task->id,
                                                'atualizarRoute' => '/atualizar/'.$task->id,
                                                'isCompleted' => true
                                            ])
                                        @endforeach
                                    </div>
                                @else
                                    <div class="alert">Não há nenhuma tarefa concluída no momento!</div>
                                @endif
                            </div>

                            <!-- Aba de Tarefas Deletadas -->
                            <div id="deleted">
                                @if ($deletedTasks->isNotEmpty())
                                    <div class="row">
                                        @foreach ($deletedTasks as $task)
                                            @include('partials.deleted-task-card', [
                                                'task' => $task,
                                                'restaurarRoute' => '/restaurar/'.$task->id,
                                                'destruirRoute' => '/destruir/'.$task->id
                                            ])
                                        @endforeach
                                    </div>
                                @else
                                    <div class="alert">Não há nenhuma tarefa deletada no momento!</div>
                                @endif
                            </div>
                        </div>
                    </div>
<div id="calendario" class="w-1/3 bg-white rounded-xl p-6 border border-gray-200 shadow-sm min-h-[500px] max-h-[87vh] overflow-hidden flex flex-col">
    <h1 class="text-xl font-bold text-gray-800 text-center mb-4 flex-shrink-0">CALENDÁRIO</h1>
    <div id="calendar" class="flex-1 min-h-0"></div>
</div>
                </div>
            </div>
        </div>

        <!-- FullCalendar JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.9/index.global.min.js"></script>

<script>
    // Dados das tarefas vindos do Laravel
    const tasks = @json($tasks ?? []);
    const completedTasks = @json($completedTasks ?? []);
    const deletedTasks = @json($deletedTasks ?? []);
</script>
    </x-app-layout>
