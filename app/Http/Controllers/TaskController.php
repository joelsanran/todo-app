<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Mostrar las tareas
    public function index()
    {
        $tasks = Task::latest()->get();

        return view('tasks.index', compact('tasks'));
    }

    // Crear una tarea
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'priority' => ['required', 'in:baja,media,alta'],
        ]);

        Task::create($data);

        return back()->with('success', 'Tarea creada.');
    }

    // Editar o marcar como hecha
    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'priority' => ['sometimes', 'required', 'in:baja,media,alta'],
            'completed' => ['sometimes', 'boolean'],
        ]);

        $task->update($data);

        return back()->with('success', 'Tarea actualizada.');
    }

    // Eliminar
    public function destroy(Task $task)
    {
        $task->delete();

        return back()->with('success', 'Tarea eliminada.');
    }
}