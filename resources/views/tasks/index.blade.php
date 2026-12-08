<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis tareas</title>
</head>
<body>
<main>
    <h1>Mis tareas</h1>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    {{-- Crear --}}
    <form class="create" method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input type="text" name="title" placeholder="Nueva tarea" maxlength="255" required>
        <select name="priority">
            <option value="baja">Baja</option>
            <option value="media" selected>Media</option>
            <option value="alta">Alta</option>
        </select>
        <button>Agregar</button>
    </form>

    {{-- Filtros y contador --}}
    <nav>
        @foreach (['todas', 'pendientes', 'completadas'] as $option)
            <a href="{{ route('tasks.index', ['filter' => $option]) }}"
               class="{{ $filter === $option ? 'active' : '' }}">
                {{ ucfirst($option) }}
            </a>
        @endforeach
    </nav>

    <p class="counter">
        Tareas pendientes: <strong>{{ $pending }}</strong>
    </p>

    {{-- Lista --}}
    <ul>
        @forelse ($tasks as $task)
            <li class="{{ $task->completed ? 'done' : '' }}">
                <span class="title">{{ $task->title }}</span>
                <small class="priority {{ $task->priority }}">
                    {{ ucfirst($task->priority) }}
                </small>

                {{-- Completar o desmarcar --}}
                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="completed" value="{{ $task->completed ? 0 : 1 }}">
                    <button>{{ $task->completed ? 'Desmarcar' : 'Completar' }}</button>
                </form>

                {{-- Editar --}}
                <details>
                    <summary>Editar</summary>
                    <form method="POST" action="{{ route('tasks.update', $task) }}">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="title" value="{{ $task->title }}" maxlength="255" required>
                        <select name="priority">
                            @foreach (['baja', 'media', 'alta'] as $priority)
                                <option value="{{ $priority }}" @selected($task->priority === $priority)>
                                    {{ ucfirst($priority) }}
                                </option>
                            @endforeach
                        </select>
                        <button>Guardar</button>
                    </form>
                </details>

                {{-- Eliminar --}}
                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                      onsubmit="return confirm('¿Eliminar esta tarea?')">
                    @csrf
                    @method('DELETE')
                    <button>Eliminar</button>
                </form>
            </li>
        @empty
            <li>No hay tareas.</li>
        @endforelse
    </ul>
</main>
</body>
</html>