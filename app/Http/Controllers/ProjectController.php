<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function index()
    {
        //dd($this->apiService->getProjects());
        $response = $this->apiService->getProjects();
        $projects = $response['data']['data'] ?? [];
        //dd(compact('projects'));
        return view('projects.index', compact('projects'));
    }

    public function show($id)
    {
        //dd($id);
        $project = $this->apiService->getProject($id);
        $tasks = $this->apiService->getTasks();
        //dd($tasks["data"]);
        
        // Filtrar tareas del proyecto
        if (isset($tasks['data'])) {
            //dd($tasks['data']["data"]);
            $projectTasks = array_filter($tasks['data']["data"], function($task) use ($id) {
                return $task['projects_id'] == $id;
            });
        } else {
            $projectTasks = [];
        }
        //dd($projectTasks);
        
        return view('projects.show', compact('project', 'projectTasks'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data = $request->only('name', 'description');
        $response = $this->apiService->createProject($data);
        //dd($response);

        if (isset($response['data'])) {
            return redirect()->route('projects.index')->with('success', 'Proyecto creado exitosamente');
        }

        return back()->withErrors(['error' => 'Error al crear el proyecto'])->withInput();
    }

    public function edit($id)
    {
        $project = $this->apiService->getProject($id);
        //dd(compact('project'));
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_archived' => 'boolean',
        ]);

        $data = $request->only('name', 'description', 'is_archived');
        //dd($this->apiService->updateProject($id, $data));
        $response = $this->apiService->updateProject($id, $data);

        if (isset($response['data'])) {
            return redirect()->route('projects.index')->with('success', 'Proyecto actualizado exitosamente');
        }

        return back()->withErrors(['error' => 'Error al actualizar el proyecto'])->withInput();
    }

    public function destroy($id)
    {
        //dd($id);
        $deleted = $this->apiService->deleteProject($id);

        if ($deleted) {
            return redirect()->route('projects.index')->with('success', 'Proyecto eliminado exitosamente');
        }

        return back()->withErrors(['error' => 'Error al eliminar el proyecto']);
    }

    public function search(Request $request)
    {
        $query = $request->get('query');
        $projects = $this->apiService->searchProjects($query);
        return view('projects.index', compact('projects'));
    }
}