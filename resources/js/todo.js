
        document.addEventListener("DOMContentLoaded", function() {
            // Controle das abas
            const tabs = document.querySelectorAll('.nav-item button');
            const tabContents = document.querySelectorAll('.tab-content > div');

            function switchTab(targetTab) {
                localStorage.setItem('abaAtiva', targetTab);
                tabs.forEach(b => b.classList.remove('active'));
                tabContents.forEach(tc => tc.classList.remove('active'));

                const activeButton = document.querySelector(`[data-target="${targetTab}"]`);
                const activeContent = document.getElementById(targetTab);

                if (activeButton && activeContent) {
                    activeButton.classList.add('active');
                    activeContent.classList.add('active');
                }
            }

            tabs.forEach(button => {
                button.addEventListener('click', () => {
                    switchTab(button.dataset.target);
                });
            });

            // Restaura a aba ativa
            const abaAtiva = localStorage.getItem('abaAtiva') || 'insert';
            switchTab(abaAtiva);

            // Função para alternar formulário de edição
            window.toggleEditForm = function(taskId) {
                const form = document.getElementById(`edit-form-${taskId}`);
                form.style.display = form.style.display === 'none' ? 'block' : 'none';
            };

            // Função para mostrar diálogo de confirmação
            window.showConfirmation = function(taskId) {
                const dialog = document.getElementById(`confirmation-dialog-${taskId}`);
                dialog.style.display = 'block';
            };

            // Função para cancelar exclusão
            window.cancelDelete = function(taskId) {
                const dialog = document.getElementById(`confirmation-dialog-${taskId}`);
                dialog.style.display = 'none';
            };
        });

        document.querySelector('title').textContent = 'Novo Título da Página';
        document.title = 'Task Flow';

        const dataUTC = new Date('2023-12-25T12:00:00Z');
        const dataLocal = dataUTC.toLocaleString('pt-BR', {
        timeZone: 'America/Sao_Paulo'
        });

        //calendario

        document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');

    
    // Converter tarefas para eventos do calendário
    function taskToEvent(task, isCompleted = false, isDeleted = false) {
        if (!task.due_date) return null; // Só mostra tarefas com data de entrega
        
        let className = `fc-event-prioridade-${task.prioridade}`;
        let title = `[${task.prioridade}] ${task.titulo}`;
        
        if (isCompleted) {
            className = 'fc-event-concluida';
            title = `✓ ${task.titulo}`;
        } else if (isDeleted) {
            return null; // Não mostrar tarefas deletadas no calendário
        } else {
            // Verificar se está atrasada
            const dueDate = new Date(task.due_date);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            dueDate.setHours(0, 0, 0, 0);
            
            if (dueDate < today) {
                className = 'fc-event-atrasada';
                title = `⚠ ${task.titulo}`;
            }
        }
        
        return {
            id: task.id,
            title: title,
            date: task.due_date,
            className: className,
            extendedProps: {
                taskData: task,
                isCompleted: isCompleted,
                isDeleted: isDeleted
            }
        };
    }
    
    // Criar eventos do calendário
    let events = [];
    
    // Tarefas não concluídas
    tasks.forEach(task => {
        const event = taskToEvent(task, false, false);
        if (event) events.push(event);
    });
    
    // Tarefas concluídas
    completedTasks.forEach(task => {
        const event = taskToEvent(task, true, false);
        if (event) events.push(event);
    });
    
    // Inicializar calendário
    const calendar = new FullCalendar.Calendar(calendarEl, {
        // Configurações básicas
        initialView: 'dayGridMonth',
        locale: 'pt-br',
        
        // Cabeçalho simplificado - apenas mês/ano, setas e botão hoje
        headerToolbar: {
            left: 'prev',
            center: 'title',
            right: 'today next'
        },
        
        // Botões personalizados
        buttonText: {
            today: 'Hoje',
            prev: '<',
            next: '>'
        },
        
        // Altura do calendário
        height: '100%',
        
        // Eventos
        events: events,
        
        // Configurações de data
        firstDay: 0, // Domingo como primeiro dia
        weekNumbers: false,
        
        // Ocultar dias de outros meses
        showNonCurrentDates: false,
        
        // Interações
        selectable: false,
        dayMaxEvents: 3, // Máximo 3 eventos por dia, depois mostra "+X more"
        
        // Evento de clique na data
        dateClick: function(info) {
            // Pode implementar aqui abertura do formulário de nova tarefa
            console.log('Data clicada:', info.dateStr);
        },
        
        // Evento de clique no evento
        eventClick: function(info) {
            const task = info.event.extendedProps.taskData;
            const isCompleted = info.event.extendedProps.isCompleted;
            
            showTaskModal(task, isCompleted);
        },
        
        // Customizar dias do mês
        dayCellDidMount: function(arg) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            const cellDate = new Date(arg.date);
            cellDate.setHours(0, 0, 0, 0);
            
            // Desfocar dias que já passaram
            if (cellDate < today) {
                arg.el.style.opacity = '0.6';
                arg.el.style.filter = 'blur(0.5px)';
                arg.el.style.background = 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%)';
            }
            
            // Destacar dia atual
            if (cellDate.getTime() === today.getTime()) {
                arg.el.style.backgroundColor = 'rgba(77, 184, 232, 0.1)';
                arg.el.style.border = '2px solid #4DB8E8';
                arg.el.style.borderRadius = '4px';
            }
            
            // Estilizar cabeçalho dos dias da semana
            if (arg.isHeader) {
                arg.el.style.fontWeight = '600';
                arg.el.style.color = '#374151';
                arg.el.style.background = 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%)';
            }
        },
        
        // Customizar título do calendário
        viewDidMount: function() {
            const titleEl = calendarEl.querySelector('.fc-toolbar-title');
            if (titleEl) {
                titleEl.style.fontSize = '1.25rem';
                titleEl.style.fontWeight = '700';
                titleEl.style.color = '#2d3748';
            }
        },
        
        // Responsividade
        windowResize: function() {
            calendar.updateSize();
        }
    });
    
    // Renderizar calendário
    calendar.render();
    
    // Aplicar estilos customizados aos botões após a renderização
    setTimeout(() => {
        const buttons = calendarEl.querySelectorAll('.fc-button');
        buttons.forEach(button => {
            button.style.borderRadius = '0.5rem';
            button.style.border = '1px solid #e2e8f0';
            button.style.fontWeight = '600';
            button.style.transition = 'all 0.2s ease';
            
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-1px)';
                this.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.1)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
    }, 100);
    
    // Função para mostrar modal com detalhes da tarefa
    function showTaskModal(task, isCompleted) {
        const modal = document.getElementById('task-modal') || createTaskModal();
        const cores = {1: '#007bff', 2: '#17a2b8', 3: '#ffc107', 4: '#fd7e14', 5: '#dc3545'};
        
        const modalContent = modal.querySelector('.task-modal-content');
        modalContent.innerHTML = `
            <div class="task-modal-header">
                <h3>${task.titulo}</h3>
                <button class="task-modal-close" onclick="closeTaskModal()">&times;</button>
            </div>
            <div class="task-modal-body">
                <div style="margin-bottom: 1rem;">
                    <span class="task-priority-badge" style="background-color: ${cores[task.prioridade]};">
                        Prioridade ${task.prioridade}
                    </span>
                    ${isCompleted ? '<span class="badge" style="background-color: #28a745; color: white; margin-left: 0.5rem;">Concluída</span>' : ''}
                </div>
                <p><strong>Observações:</strong></p>
                <p>${task.observacoes}</p>
                <p><strong>Data de Entrega:</strong> ${new Date(task.due_date).toLocaleDateString('pt-BR')}</p>
                <p><strong>Criada em:</strong> ${new Date(task.created_at).toLocaleDateString('pt-BR')} às ${new Date(task.created_at).toLocaleTimeString('pt-BR')}</p>
                ${task.data_conclusao ? `<p><strong>Concluída em:</strong> ${new Date(task.data_conclusao).toLocaleDateString('pt-BR')} às ${new Date(task.data_conclusao).toLocaleTimeString('pt-BR')}</p>` : ''}
            </div>
        `;
        
        modal.style.display = 'flex';
    }
    
    // Criar modal se não existir
    function createTaskModal() {
        const modal = document.createElement('div');
        modal.id = 'task-modal';
        modal.className = 'task-modal';
        modal.innerHTML = '<div class="task-modal-content"></div>';
        
        modal.onclick = function(e) {
            if (e.target === modal) {
                closeTaskModal();
            }
        };
        
        document.body.appendChild(modal);
        return modal;
    }
    
    // Função global para fechar modal
    window.closeTaskModal = function() {
        const modal = document.getElementById('task-modal');
        if (modal) {
            modal.style.display = 'none';
        }
    };
    
    // Fechar modal com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeTaskModal();
        }
    });
});

