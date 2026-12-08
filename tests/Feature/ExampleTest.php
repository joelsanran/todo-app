<?php

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirige al listado de tareas', function () {
    $this->get('/')->assertRedirect('/tasks');
});

it('crea una tarea', function () {
    $this->post('/tasks', ['title' => 'Estudiar', 'priority' => 'alta']);

    $this->assertDatabaseHas('tasks', ['title' => 'Estudiar']);
});

it('no permite crear una tarea vacía', function () {
    $this->post('/tasks', ['title' => '   ', 'priority' => 'media'])
        ->assertSessionHasErrors('title');

    $this->assertDatabaseCount('tasks', 0);
});

it('completa y elimina una tarea', function () {
    $task = Task::create(['title' => 'Probar', 'priority' => 'baja']);

    $this->patch("/tasks/{$task->id}", ['completed' => true]);
    expect($task->fresh()->completed)->toBeTrue();

    $this->delete("/tasks/{$task->id}");
    $this->assertDatabaseCount('tasks', 0);
});
