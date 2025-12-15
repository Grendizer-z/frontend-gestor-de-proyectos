<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Session;

class ApiService
{
    protected $client;
    protected $baseUrl;

    public function __construct()
    {
        // URL base de tu API
        $this->baseUrl = 'http://127.0.0.1:8001/api';
        
        // Crear instancia del cliente Guzzle
        $this->client = new Client([
            'base_uri' => $this->baseUrl,  // Todas las peticiones usarán esta base
            'timeout'  => 10.0,             // Timeout de 10 segundos
        ]);
    }

    /**
     * Obtener headers con token de autenticación
     * El token se guarda en la sesión después del login
     */
    protected function getHeaders()
    {
        $token = Session::get('api_token');  // Obtener token de la sesión
        
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
        
        // Si hay token, agregarlo al header Authorization
        if ($token) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }
        
        return $headers;
    }

    /**
     * Método genérico para hacer peticiones
     * 
     * @param string $method - GET, POST, PUT, DELETE
     * @param string $endpoint - Ruta del endpoint ej: /Projects
     * @param array $data - Datos a enviar
     * @return array - Respuesta parseada como array
     */
    protected function request($method, $endpoint, $data = [])
    {
        try {
            // Opciones de la petición
            $options = [
                'headers' => $this->getHeaders()  // Headers con autenticación
            ];
            
            // Si hay datos para enviar
            if (!empty($data)) {
                if ($method === 'GET') {
                    // GET: los datos van en query string (?key=value)
                    $options['query'] = $data;
                } else {
                    // POST/PUT/DELETE: los datos van en el body como JSON
                    $options['json'] = $data;
                }
            }
            
            // Hacer la petición HTTP
            // $endpoint se combina con base_uri automáticamente
            $response = $this->client->request($method, $endpoint, $options);
            
            // Parsear respuesta JSON y retornar como array
            return json_decode($response->getBody(), true);
            
        } catch (RequestException $e) {
            // Manejar errores
            if ($e->hasResponse()) {
                // Hay respuesta del servidor (error 4xx o 5xx)
                return json_decode($e->getResponse()->getBody(), true);
            }
            // Error de conexión
            return ['error' => $e->getMessage()];
        }
    }

    // ==========================================
    // EJEMPLO 1: LOGIN (POST con datos)
    // ==========================================
    public function login(array $credentials)
    {
        
        //dd($credentials);
        $response = $this->client->request('POST', 'http://127.0.0.1:8001/api/auth/login', ['json' => $credentials]);
        //dd($response->getBody()->getContents());

        return json_decode($response->getBody()->getContents(), true);
    }

    public function logout()
    {
        //dd($this->request('POST', 'http://127.0.0.1:8001/api/auth/logout'));
        $response = $this->request('POST', 'http://127.0.0.1:8001/api/logout');
    }

    // ==========================================
    // EJEMPLO 2: OBTENER PROYECTOS (GET)
    // ==========================================
    public function getProjects()
    {
        // Hace: GET http://127.0.0.1:8000/api/Projects
        // Headers: Authorization: Bearer {token}
        
        $response = $this->request('GET', 'http://127.0.0.1:8001/api/Projects');
        
        // La API retorna:
        // {
        //     "data": [
        //         {"id": 1, "name": "Proyecto 1", ...},
        //         {"id": 2, "name": "Proyecto 2", ...}
        //     ]
        // }
        
        return $response;
    }

    // ==========================================
    // EJEMPLO 3: CREAR PROYECTO (POST)
    // ==========================================
    public function createProject($data)
    {
        // Hace: POST http://127.0.0.1:8000/api/Projects
        // Headers: Authorization: Bearer {token}
        // Body: {"name": "...", "description": "..."}
        
        return $this->request('POST', 'http://127.0.0.1:8001/api/Projects', $data);
    }

    public function getProject($id)
    {
        // Hace: PUT http://127.0.0.1:8000/api/Projects/5
        // Headers: Authorization: Bearer {token}
        // Body: {"name": "...", "description": "...", "is_archived": true}
        //dd($this->request('GET', '/Projects/' . $id));
        return $this->request('GET', 'http://127.0.0.1:8001/api/Projects/' . $id);
    }

    // ==========================================
    // EJEMPLO 4: ACTUALIZAR PROYECTO (PUT)
    // ==========================================
    public function updateProject($id, $data)
    {
        // Hace: PUT http://127.0.0.1:8000/api/Projects/5
        // Headers: Authorization: Bearer {token}
        // Body: {"name": "...", "description": "...", "is_archived": true}
        
        return $this->request('PUT', 'http://127.0.0.1:8001/api/Projects/' . $id, $data);
    }

    // ==========================================
    // EJEMPLO 5: ELIMINAR PROYECTO (DELETE)
    // ==========================================
    public function deleteProject($id)
    {
        // Hace: DELETE http://127.0.0.1:8000/api/Projects/5
        // Headers: Authorization: Bearer {token}
        
        try {
            $this->request('DELETE', '/Projects/' . $id);
            return true;  // Éxito
        } catch (\Exception $e) {
            return false;  // Error
        }
    }

    // ==========================================
    // EJEMPLO 6: BUSCAR PROYECTOS (GET con query)
    // ==========================================
    public function searchProjects($query)
    {
        // Hace: GET http://127.0.0.1:8000/api/Projects/search?query=mi+busqueda
        // Headers: Authorization: Bearer {token}
        
        return $this->request('GET', '/Projects/search', ['query' => $query]);
    }

    // ==========================================
    // EJEMPLO 7: CREAR TAREA (POST)
    // ==========================================
    public function createTask($data)
    {
        // Hace: POST http://127.0.0.1:8000/api/Tasks
        // Body: {
        //     "projects_id": 5,
        //     "title": "Mi tarea",
        //     "due_date": "2025-12-31",
        //     "is_completed": false
        // }
        
        return $this->request('POST', '/Tasks', $data);
    }
}

// ==========================================
// CÓMO USAR EL SERVICIO EN UN CONTROLADOR
// ==========================================

/*
use App\Services\ApiService;

class ProjectController extends Controller
{
    protected $apiService;

    public function __construct(ApiService $apiService)
    {
        // Laravel inyecta automáticamente el servicio
        $this->apiService = $apiService;
    }

    public function index()
    {
        // Obtener proyectos de la API
        $projects = $this->apiService->getProjects();
        
        // $projects ahora contiene:
        // [
        //     "data" => [
        //         ["id" => 1, "name" => "Proyecto 1"],
        //         ["id" => 2, "name" => "Proyecto 2"]
        //     ]
        // ]
        
        // Pasar a la vista
        return view('projects.index', compact('projects'));
    }

    public function store(Request $request)
    {
        $data = [
            'name' => $request->name,
            'description' => $request->description
        ];
        
        // Crear proyecto en la API
        $response = $this->apiService->createProject($data);
        
        if (isset($response['data'])) {
            return redirect()->route('projects.index')
                ->with('success', 'Proyecto creado');
        }
        
        return back()->withErrors(['error' => 'Error al crear']);
    }
}
*/