<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\VerifyLogin;
use App\Http\Requests\VarifyRegister;
use App\Models\Cliente;
class UserController extends Controller
{
    public function loginForm(){
        return view('pages.login');
    }
    public function registerForm(){
       return view('pages.register'); 
    }
    public function login(VerifyLogin $request)
    {
        $credentials = $request->validated();

        if (Auth::guard('clientes')->attempt($credentials)) {
            $request->session()->regenerate();

            // Redirige a la ruta anterior
            return redirect()->intended(url()->previous());
        }

        return back()->withErrors([
            'email' => 'Las credenciales no son válidas.',
        ])->withInput();
    }

    public function register(VarifyRegister $request)
    {
       $cliente = Cliente::create([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'gmail' => $request->gmail,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'password' => Hash::make($request->password),
        ]);

         // Iniciar sesión automáticamente (opcional)
        auth()->guard('clientes')->login($cliente);

         return redirect()->intended()->with('success', 'Registro exitoso. Bienvenido/a, ' . $cliente->nombres);
    }
    public function logout(){
         // Cierra la sesión del guard "clientes"
        auth('clientes')->logout();

        // Invalida la sesión y regenera el token CSRF
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        // Redirige al login o página de inicio
        return redirect()->route('/'); // Cambia esta ruta si es necesario
    }
}
