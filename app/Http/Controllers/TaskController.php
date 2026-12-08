<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    private array $messages = ['title.required' => 'Escribe un título para la tarea.'];

    public function index(Request $request)
    {
        $filter = $request->query('filter', 'todas');
        $query = Task::latest();

        if ($filter === 'pendientes') {
            $query->where('completed', false);
        } elseif ($filter === 'completadas') {
            $query->where('completed', true);
        }

        return Inertia::render('Tasks/Index', [
            'tasks' => $query->get(),
            'filter' => $filter,
            'pending' => Task::where('completed', false)->count(),
            'total' => Task::count(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'priority' => ['required', 'in:baja,media,alta'],
        ], $this->messages);

        Task::create($data);

        return back()->with('success', 'Tarea creada.');
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'priority' => ['sometimes', 'required', 'in:baja,media,alta'],
            'completed' => ['sometimes', 'boolean'],
        ], $this->messages);

        $task->update($data);

        return back()->with('success', 'Tarea actualizada.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return back()->with('success', 'Tarea eliminada.');
    }
}