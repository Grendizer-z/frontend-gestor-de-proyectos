<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Task Manager</title>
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
        
        .navbar h1 { font-size: 20px; }
        
        .navbar-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .navbar a, .navbar button {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            background: #555;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .navbar a:hover, .navbar button:hover { background: #666; }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        h2 { margin-bottom: 20px; color: #333; }
        
        .btn-primary {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 15px;
        }
        
        .btn-primary:hover { background: #0056b3; }
        
        .welcome-text {
            font-size: 18px;
            color: #666;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>Task Manager</h1>
        <div class="navbar-right">
            <span>{{ Session::get('user')['name'] ?? 'Usuario' }}</span>
            <a href="{{ route('projects.index') }}">Proyectos</a>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit">Cerrar Sesión</button>
            </form>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <h2>Bienvenido al Dashboard</h2>
            <p class="welcome-text">
                Gestiona tus proyectos y tareas de manera eficiente.<br>
                Comienza creando un nuevo proyecto o accede a tus proyectos existentes.
            </p>
            <a href="{{ route('projects.index') }}" class="btn-primary">Ver Mis Proyectos</a>
        </div>
    </div>
</body>
</html>