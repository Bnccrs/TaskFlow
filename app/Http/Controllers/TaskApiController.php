<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class TaskApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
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

        return response()->json([
            'tasks' => $tasks,
            'completedTasks' => $completedTasks,
            'deletedTasks' => $deletedTasks,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'observacoes' => 'nullable|string',
            'prioridade' => 'required|integer|between:1,5',
            'due_date' => 'nullable|date',
            'concluido' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $task = new Task();
        $task->titulo = $request->titulo;
        $task->observacoes = $request->observacoes ?? '';
        $task->prioridade = $request->prioridade;
        $task->concluido = $request->has('concluido') ? $request->concluido : false;
        $task->due_date = $request->due_date;
        $task->user_id = auth()->id();

        if ($task->concluido) {
            $task->data_conclusao = now();
        }

        $task->save();

        return response()->json($task, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        return response()->json($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'observacoes' => 'nullable|string',
            'prioridade' => 'required|integer|between:1,5',
            'due_date' => 'nullable|date',
            'concluido' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $task = Task::where('user_id', auth()->id())->findOrFail($id);

        $wasCompleted = $task->concluido;

        $task->titulo = $request->titulo;
        $task->observacoes = $request->observacoes ?? '';
        $task->prioridade = $request->prioridade;
        $task->due_date = $request->due_date;

        if ($request->has('concluido')) {
            $task->concluido = $request->concluido;

            // Se estava incompleta e agora está completa
            if (!$wasCompleted && $task->concluido) {
                $task->data_conclusao = now();
            }
            // Se estava completa e agora está incompleta
            elseif ($wasCompleted && !$task->concluido) {
                $task->data_conclusao = null;
            }
        }

        $task->save();

        return response()->json($task);
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(string $id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        $task->delete(); // Soft delete

        return response()->json(null, 204);
    }

    /**
     * Toggle task completion status
     */
    public function toggleComplete(string $id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);

        $task->concluido = !$task->concluido;
        $task->data_conclusao = $task->concluido ? now() : null;

        $task->save();

        return response()->json([
            'message' => $task->concluido ? 'Tarefa concluída!' : 'Tarefa reaberta!',
            'task' => $task
        ]);
    }

    /**
     * Restore a soft deleted task
     */
    public function restore(string $id)
    {
        $task = Task::withTrashed()
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        $task->restore();

        return response()->json([
            'message' => 'Tarefa restaurada com sucesso!',
            'task' => $task
        ]);
    }

    /**
     * Permanently delete a task
     */
    public function forceDestroy(string $id)
    {
        $task = Task::withTrashed()
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        $task->forceDelete();

        return response()->json([
            'message' => 'Tarefa excluída permanentemente!'
        ]);
    }

    /**
     * Get tasks by priority
     */
    public function getByPriority(int $priority)
    {
        $tasks = Task::where('user_id', auth()->id())
            ->where('prioridade', $priority)
            ->where('concluido', false)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($tasks);
    }

    /**
     * Get overdue tasks
     */
    public function getOverdue()
    {
        $tasks = Task::where('user_id', auth()->id())
            ->where('concluido', false)
            ->where('due_date', '<', now()->toDateString())
            ->orderBy('due_date', 'asc')
            ->get();

        return response()->json($tasks);
    }

    /**
     * Get tasks due today
     */
    public function getDueToday()
    {
        $tasks = Task::where('user_id', auth()->id())
            ->where('concluido', false)
            ->whereDate('due_date', now()->toDateString())
            ->orderBy('prioridade', 'desc')
            ->get();

        return response()->json($tasks);
    }
}
