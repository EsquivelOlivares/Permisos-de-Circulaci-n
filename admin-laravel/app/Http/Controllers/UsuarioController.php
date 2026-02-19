<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::withCount(['vehiculos', 'permisos'])
                          ->orderBy('created_at', 'desc')
                          ->get();
        
        return response()->json($usuarios);
    }

    public function store(Request $request)
    {
        $request->validate([
            'rut' => 'required|string|unique:usuarios,rut',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
            'comuna' => 'nullable|string|max:50',
            'password' => 'required|string|min:6',
            'role' => 'sometimes|in:ciudadano,funcionario,admin'
        ]);

        $data = $request->all();
        $data['password'] = Hash::make($request->password);
        
        $usuario = Usuario::create($data);
        
        return response()->json([
            'message' => 'Usuario creado correctamente',
            'usuario' => $usuario->loadCount(['vehiculos', 'permisos'])
        ], 201);
    }

    public function show($id)
    {
        $usuario = Usuario::with(['vehiculos', 'permisos.vehiculo'])
                          ->withCount(['vehiculos', 'permisos'])
                          ->findOrFail($id);
        
        return response()->json($usuario);
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);
        
        $request->validate([
            'rut' => ['required', 'string', Rule::unique('usuarios')->ignore($usuario->id)],
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('usuarios')->ignore($usuario->id)],
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
            'comuna' => 'nullable|string|max:50',
            'password' => 'nullable|string|min:6',
            'role' => 'sometimes|in:ciudadano,funcionario,admin',
            'activo' => 'sometimes|boolean'
        ]);

        $data = $request->except('password');
        
        if ($request->has('password') && $request->password) {
            $data['password'] = Hash::make($request->password);
        }
        
        $usuario->update($data);
        
        return response()->json([
            'message' => 'Usuario actualizado correctamente',
            'usuario' => $usuario->loadCount(['vehiculos', 'permisos'])
        ]);
    }

    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        
        // Verificar si tiene vehículos o permisos
        if ($usuario->vehiculos()->count() > 0 || $usuario->permisos()->count() > 0) {
            return response()->json([
                'error' => 'No se puede eliminar el usuario porque tiene vehículos o permisos asociados'
            ], 400);
        }
        
        $usuario->delete();
        
        return response()->json([
            'message' => 'Usuario eliminado correctamente'
        ]);
    }
}