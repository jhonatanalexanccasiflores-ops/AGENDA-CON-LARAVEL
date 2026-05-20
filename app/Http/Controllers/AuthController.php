<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        if (session()->has('usuario')) {
            return redirect('/welcome');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $user = Usuario::where('usuario', $request->usuario)
            ->where('estado', 'ACTIVO')
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session(['usuario' => $user]);

            return redirect('/welcome')
                ->with('success', '👋 Bienvenido ' . $user->nombre);
        }

        return back()->with('error', 'Usuario o contraseña incorrectos');
    }

    public function registerForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|min:2',
            'apellido' => 'required|min:2',
            'usuario' => 'required|min:3|unique:usuarios,usuario',
            'password' => 'required|min:4'
        ]);

        Usuario::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'usuario' => $request->usuario,
            'password' => Hash::make($request->password),
            'rol' => 'USUARIO',
            'estado' => 'ACTIVO'
        ]);

        return redirect('/login')
            ->with('success', '✅ Usuario registrado correctamente');
    }

    public function logout()
    {
        session()->forget('usuario');
        return redirect('/login');
    }
}