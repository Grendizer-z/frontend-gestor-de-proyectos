<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    protected $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $response = $this->apiService->login($request->only('email', 'password'));
        //dd(back()->withErrors(['email' => $response['message'] ?? 'Credenciales incorrectas'])->withInput());

        if (isset($response['success']) && $response['success'] === true) {
            // Guardar token y usuario en sesión
            Session::put('api_token', $response['data']['token']);
            Session::put('user', $response['data']['user']);
            return redirect()->route('dashboard')->with('success', 'Bienvenido, '.$response["data"]["user"]["name"]);
        }

        return back()->withErrors(['email' => $response['message'] ?? 'Credenciales incorrectas'])->withInput();
    }


    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|min:6|confirmed',
        ]);

        $response = $this->apiService->register($request->only('name', 'email', 'password', 'password_confirmation'));

        if (isset($response['data']['token'])) {
            Session::put('api_token', $response['data']['token']);
            Session::put('user', $response['data']['user']);
            return redirect()->route('dashboard')->with('success', 'Cuenta creada exitosamente!');
        }

        return back()->withErrors(['email' => 'Error al crear la cuenta'])->withInput();
    }

    public function logout()
    {
        //dd($this->apiService->logout());
        $this->apiService->logout();
        Session::flush();
        return redirect()->route('auth.login')->with('success', 'Sesión cerrada exitosamente');
    }
}