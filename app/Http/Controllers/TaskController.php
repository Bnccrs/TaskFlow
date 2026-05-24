<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
   public function paginaPrincipal() {
    // Filtrar tarefas apenas do usuário autenticado
    $tasks = Task::where('user_id', auth()->id())
                ->where('concluido', false)
                ->orderBy('prioridade', 'desc')
                ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END') // Sem data por último
                ->orderBy('due_date', 'asc') // Data mais próxima primeiro
                ->get();

    $completedTasks = Task::where('user_id', auth()->id())
                        ->where('concluido', true)
                        ->orderBy('prioridade', 'desc')
                        ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
                        ->orderBy('due_date', 'asc')
                        ->get();

    $deletedTasks = Task::where('user_id', auth()->id())
                        ->onlyTrashed()
                        ->orderBy('prioridade', 'desc')
                        ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
                        ->orderBy('due_date', 'asc')
                        ->get();

    return view("inserir", [
        'tasks' => $tasks,
        'completedTasks' => $completedTasks,
        'deletedTasks' => $deletedTasks,
    ]);
}

    public function store(Request $request) {
        $task = new Task;

        $task->titulo = $request->titulo;
        $task->observacoes = $request->observacoes;
        $task->prioridade = $request->prioridade;
        $task->concluido = $request->has('concluido') ? $request->concluido : false;
        $task->due_date = $request->due_date;
        $task->user_id = auth()->id(); // ADICIONADO: associar ao usuário autenticado
        
        $dateTime = new DateTime();
        $task->data_conclusao = $request->has('concluido') ? $dateTime : null;

        $task->save();

        return redirect('/');
    }

    public function atualizar(Request $request) {
        $data = $request->all();

        $data["concluido"] = $request->has('concluido') ? $request->concluido : false;
        $data["due_date"] = $request->due_date;

        $dateTime = new DateTime();
        $data["data_conclusao"] = $request->has('concluido') ? $dateTime : null;

        // Verificar se a tarefa pertence ao usuário antes de atualizar
        $task = Task::where('id', $request->id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        $task->update($data);

        return redirect()->back();
    }

    public function concluir($id) {
        // Verificar se a tarefa pertence ao usuário antes de atualizar
        Task::where('id', $id)
            ->where('user_id', auth()->id())
            ->update([
                'concluido' => true, 
                'data_conclusao' => new DateTime
            ]);

        return redirect()->back();
    }

    public function desconcluir($id) {
        // Verificar se a tarefa pertence ao usuário antes de atualizar
        Task::where('id', $id)
            ->where('user_id', auth()->id())
            ->update([
                'concluido' => false, 
                'data_conclusao' => null
            ]);

        return redirect()->back();
    }

    public function deletar($id) {
        // Verificar se a tarefa pertence ao usuário antes de deletar
        $task = Task::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();
                    
        $task->delete();

        return redirect()->back();
    }

    public function destruir($id) {
        // Verificar se a tarefa pertence ao usuário antes de excluir permanentemente
        $task = Task::withTrashed()
                    ->where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();
                    
        $task->forceDelete();

        return redirect()->back();
    }

    public function restaurar($id) {
        // Verificar se a tarefa pertence ao usuário antes de restaurar
        $task = Task::withTrashed()
                    ->where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();
                    
        $task->restore();

        return redirect()->back();
    }

    /**
     * Método adicional para garantir que todas as operações verificam o proprietário
     */
    private function getUserTask($id)
    {
        return Task::where('id', $id)
                   ->where('user_id', auth()->id())
                   ->firstOrFail();
    }

    private function getUserTaskWithTrashed($id)
    {
        return Task::withTrashed()
                   ->where('id', $id)
                   ->where('user_id', auth()->id())
                   ->firstOrFail();
    }
}