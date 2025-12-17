<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function index()
    {
        // Asumo que su ApiService tiene un método para obtener todas las tareas
        $response = $this->apiService->getTasks(); 

        // Manejo de errores de la API
        if (!isset($response['data'])) {
            // Si hay un error, redirigir con un mensaje de error
            return back()->withErrors(['error' => $response['message'] ?? 'Error al cargar las tareas.']);
        }

        // Devolver la vista con la lista de tareas
        return view('tasks.index', [
            'tasks' => $response['data']
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'projects_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ]);

        $data = $request->only('projects_id', 'title', 'due_date');
        $data['is_completed'] = false;
        
        $response = $this->apiService->createTask($data);

        if (isset($response['data'])) {
            return redirect()->back()->with('success', 'Tarea creada exitosamente');
        }

        return back()->withErrors(['error' => 'Error al crear la tarea'])->withInput();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'due_date' => 'nullable|date',
            'is_completed' => 'boolean',
        ]);

        $data = $request->only('title', 'due_date', 'is_completed');
        $response = $this->apiService->updateTask($id, $data);

        if (isset($response['data'])) {
            return redirect()->back()->with('success', 'Tarea actualizada exitosamente');
        }

        return back()->withErrors(['error' => 'Error al actualizar la tarea'])->withInput();
    }

    public function destroy($id)
    {
        $deleted = $this->apiService->deleteTask($id);
        //dd($deleted);

        if ($deleted) {
            return redirect()->back()->with('success', 'Tarea eliminada exitosamente');
        }

        return back()->withErrors(['error' => 'Error al eliminar la tarea']);
    }

    public function toggleComplete($id)
    {
        $task = $this->apiService->getTask($id);
        //dd($id);
        if (isset($task['data'])) {
            
            $data = [
                'title' => $task['data']['title'],
                'is_completed' => !$task['data']['is_completed'],
                'projects_id' => $task['data']['projects_id'],
            ];
            
            if (isset($task['data']['due_date'])) {
                $data['due_date'] = $task['data']['due_date'];
            }
            
            $this->apiService->updateTask($id, $data);
        }

        return redirect()->back()->with('success', 'Estado de tarea actualizado');
    }
}
