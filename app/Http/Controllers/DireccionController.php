<?php

namespace App\Http\Controllers;

use App\Models\Direccion;
use Illuminate\Http\Request;

class DireccionController extends Controller
{
    private function auth()
    {
        if (!session()->has('usuario')) {
            return redirect('/login')->send();
        }
    }

    public function index()
    {
        $this->auth();

        $direcciones = Direccion::all();
        return view('direcciones.index', compact('direcciones'));
    }

    public function create()
    {
        $this->auth();
        return view('direcciones.create');
    }

    public function store(Request $request)
    {
        $this->auth();

        $request->validate([
            'nombre' => 'required|min:2',
            'apellido' => 'required|min:2',
            'telefono' => 'required|regex:/^[0-9]{9}$/',
            'correo' => 'required|email',
            'direccion' => 'required'
        ], [
            'telefono.regex' => '❌ El teléfono debe tener 9 números',
            'correo.email' => '❌ Correo inválido'
        ]);

        Direccion::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'direccion' => $request->direccion
        ]);

        return redirect('/agenda')
            ->with('success', '✅ Contacto creado correctamente');
    }

    public function edit($id)
    {
        $this->auth();

        $direccion = Direccion::findOrFail($id);
        return view('direcciones.edit', compact('direccion'));
    }

    public function update(Request $request, $id)
    {
        $this->auth();

        $request->validate([
            'nombre' => 'required|min:2',
            'apellido' => 'required|min:2',
            'telefono' => 'required|regex:/^[0-9]{9}$/',
            'correo' => 'required|email',
            'direccion' => 'required'
        ]);

        $direccion = Direccion::findOrFail($id);

        $direccion->update([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'direccion' => $request->direccion
        ]);

        return redirect('/agenda')
            ->with('success', '✏️ Contacto actualizado correctamente');
    }

    public function destroy($id)
    {
        $this->auth();

        Direccion::destroy($id);

        return redirect('/agenda')
            ->with('success', '🗑️ Contacto eliminado correctamente');
    }
}