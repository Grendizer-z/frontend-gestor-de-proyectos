<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Session;
use GuzzleHttp\Exception\ClientException;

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
        //dd("problemas");
        try {
            
            // Opciones de la petición
            $options = [
                'headers' => $this->getHeaders()  // Headers con autenticación
            ];
            
            // Si hay datos para enviar
            if (!empty($data)) 
            { 
                if ($method === 'GET') 
                { 
                    $options['query'] = $data; 
                } elseif (in_array($method, ['POST', 'PUT', 'PATCH'])) 
                { 
                    $options['json'] = $data; 
                } 
            }
            // Hacer la petición HTTP
            // $endpoint se combina con base_uri automáticamente
            //dd($endpoint);
            $response = $this->client->request($method, $endpoint, $options);
            //dd(json_decode($response->getBody(), true));
            // Parsear respuesta JSON y retornar como array
            return json_decode($response->getBody(), true);
        }
        catch(ClientException $e) {
            $response = $e->getResponse();
            return json_decode((string) $response->getBody(), true);
        }
        catch (RequestException $e) {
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
        try {
            $response = $this->client->request(
                'POST',
                'http://127.0.0.1:8001/api/auth/login',
                ['json' => $credentials]
            );

            return json_decode($response->getBody()->getContents(), true);

        } catch (ClientException $e) {
            // Errores 4xx (ej. credenciales inválidas)
            $response = $e->getResponse();
            return json_decode((string) $response->getBody(), true);

        } catch (RequestException $e) {
            // Errores de conexión o 5xx
            if ($e->hasResponse()) {
                return json_decode((string) $e->getResponse()->getBody(), true);
            }
            return ['error' => $e->getMessage()];
        }
    }

    function register(array $credentials){
        $response=$this->client->request(
            'POST',
            'http://127.0.0.1:8001/api/auth/register',
            ['json' => $credentials]
        );
        return json_decode($response->getBody()->getContents(), true);
    }
    public function logout()
    {
        //dd($this->request('POST', 'http://127.0.0.1:8001/api/auth/logout'));
        $response = $this->request('POST', 'http://127.0.0.1:8001/api/auth/logout');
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
            $this->request('DELETE', 'http://127.0.0.1:8001/api/Projects/' . $id);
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

    public function getTasks()
    {
        // Hace: GET http://127.0.0.1:8001/api/Tasks
        // Headers: Authorization: Bearer {token}
        //dd($this->request('GET', 'http://127.0.0.1:8001/api/Tasks' ));
        
        return $this->request('GET', 'http://127.0.0.1:8001/api/Tasks' );
    }

    // ... dentro de la clase ApiService

    // ==========================================
    // NUEVO: OBTENER UNA TAREA ESPECÍFICA (GET)
    // ==========================================
    /**
     * Obtiene una tarea específica por su ID.
     *
     * @param int $id
     * @return array
     */
    public function getTask($id)
    {
        // Hace: GET http://127.0.0.1:8001/api/Tasks/{id}
        // Headers: Authorization: Bearer {token}
        
        return $this->request('GET', "http://127.0.0.1:8001/api/Tasks/{$id}");
    }

// ...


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
        
        return $this->request('POST', 'http://127.0.0.1:8001/api/Tasks/', $data);
    }

    public function deleteTask(int $id)
{
    try {
        //dd($id);
        $response = $this->client->request(
            'DELETE',
            "http://127.0.0.1:8001/api/Tasks/{$id}", // 👈 usa la ruta correcta
            [
                'headers' => $this->getHeaders()
            ]
        );

        return json_decode($response->getBody()->getContents(), true);

    } catch (\GuzzleHttp\Exception\ClientException $e) {
        //dd("A");
        // Errores 4xx (ej. tarea no encontrada)
        $response = $e->getResponse();
        return json_decode((string) $response->getBody(), true);

    } catch (\GuzzleHttp\Exception\RequestException $e) {
        //dd("B");
        // Errores de conexión o 5xx
        if ($e->hasResponse()) {
            return json_decode((string) $e->getResponse()->getBody(), true);
        }
        return ['error' => $e->getMessage()];
    }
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