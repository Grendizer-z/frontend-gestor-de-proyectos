<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto - {{ $project['data']['name'] ?? '' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        
        .navbar {
            background: #333;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        
        .card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        
        .task-item {
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .task-completed { background: #d4edda; }
        
        .task-info h4 { margin-bottom: 5px; }
        .task-info small { color: #666; }
        
        .task-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .alert-success { background: #d4edda; color: #155724; }
        
        .form-inline {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }
        
        .form-group {
            flex: 1;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
        }
        
        input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>{{ $project['data']['name'] ?? 'Proyecto' }}</h1>
        <div>
            <a href="{{ route('projects.index') }}">Volver a Proyectos</a>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <h2>Información del Proyecto</h2>
            <p><strong>Descripción:</strong> {{ $project['data']['description'] ?? 'Sin descripción' }}</p>
            <p><strong>Estado:</strong> {{ $project['data']['is_archived'] ? 'Archivado' : 'Activo' }}</p>
            <div style="margin-top: 15px;">
                <a href="{{ route('projects.edit', $project['data']['id']) }}" class="btn btn-primary">Editar Proyecto</a>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-bottom: 20px;">Agregar Nueva Tarea</h3>
            <form action="{{ route('tasks.store') }}" method="POST" class="form-inline">
                @csrf
                <input type="hidden" name="projects_id" value="{{ $project['data']['id'] }}">
                
                <div class="form-group">
                    <label for="title">Título de la Tarea</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="due_date">Fecha Límite</label>
                    <input type="date" id="due_date" name="due_date">
                </div>
                
                <button type="submit" class="btn btn-success">+ Agregar</button>
            </form>
        </div>

        <div class="card">
            <h3 style="margin-bottom: 20px;">Tareas del Proyecto</h3>
            
            @if(count($projectTasks) > 0)
                @foreach($projectTasks as $task)
                    <div class="task-item {{ $task['is_completed'] ? 'task-completed' : '' }}">
                        <div class="task-info">
                            <h4>{{ $task['title'] }}</h4>
                            <small>
                                @if($task['due_date'])
                                    Fecha límite: {{ $task['due_date'] }}
                                @else
                                    Sin fecha límite
                                @endif
                                - {{ $task['is_completed'] ? 'Completada' : 'Pendiente' }}
                            </small>
                        </div>
                        <div class="task-actions">
                            <form action="{{ route('tasks.toggle', $task['id']) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">
                                    {{ $task['is_completed'] ? 'Marcar Pendiente' : 'Completar' }}
                                </button>
                            </form>
                            <form action="{{ route('tasks.destroy', $task['id']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar tarea?')">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @else
                <p style="text-align: center; color: #999; padding: 30px;">
                    No hay tareas en este proyecto. ¡Agrega la primera!
                </p>
            @endif
        </div>
    </div>
</body>
</html>