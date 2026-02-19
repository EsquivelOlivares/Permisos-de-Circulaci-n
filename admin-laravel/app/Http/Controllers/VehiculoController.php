<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehiculoController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehiculo::with(['usuario' => function($q) {
            $q->select('id', 'rut', 'nombre', 'apellido');
        }])->withCount('permisos');

        // Filtros
        if ($request->has('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->has('patente')) {
            $query->where('patente', 'LIKE', '%' . $request->patente . '%');
        }

        $vehiculos = $query->orderBy('created_at', 'desc')->get();

        return response()->json($vehiculos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'patente' => 'required|string|unique:vehiculos,patente|max:10',
            'marca' => 'required|string|max:50',
            'modelo' => 'required|string|max:50',
            'año' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'tipo' => 'required|in:automovil,camioneta,moto,camion,bus',
            'color' => 'nullable|string|max:30',
            'numero_motor' => 'nullable|string|max:50',
            'numero_chasis' => 'nullable|string|max:50',
            'avaluo_fiscal' => 'required|numeric|min:0',
            'usuario_id' => 'required|exists:usuarios,id'
        ]);

        // Verificar que el usuario existe y está activo
        $usuario = Usuario::findOrFail($request->usuario_id);
        if (!$usuario->activo) {
            return response()->json([
                'error' => 'No se puede asignar un vehículo a un usuario inactivo'
            ], 400);
        }

        $vehiculo = Vehiculo::create($request->all());

        return response()->json([
            'message' => 'Vehículo creado correctamente',
            'vehiculo' => $vehiculo->load('usuario')
        ], 201);
    }

    public function show($id)
    {
        $vehiculo = Vehiculo::with(['usuario', 'permisos' => function($q) {
            $q->orderBy('año', 'desc');
        }])->findOrFail($id);

        return response()->json($vehiculo);
    }

    public function update(Request $request, $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);

        $request->validate([
            'patente' => ['required', 'string', 'max:10', Rule::unique('vehiculos')->ignore($vehiculo->id)],
            'marca' => 'required|string|max:50',
            'modelo' => 'required|string|max:50',
            'año' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'tipo' => 'required|in:automovil,camioneta,moto,camion,bus',
            'color' => 'nullable|string|max:30',
            'numero_motor' => 'nullable|string|max:50',
            'numero_chasis' => 'nullable|string|max:50',
            'avaluo_fiscal' => 'required|numeric|min:0',
            'usuario_id' => 'required|exists:usuarios,id'
        ]);

        $vehiculo->update($request->all());

        return response()->json([
            'message' => 'Vehículo actualizado correctamente',
            'vehiculo' => $vehiculo->load('usuario')
        ]);
    }

    public function destroy($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);

        // Verificar si tiene permisos asociados
        if ($vehiculo->permisos()->count() > 0) {
            return response()->json([
                'error' => 'No se puede eliminar el vehículo porque tiene permisos asociados'
            ], 400);
        }

        $vehiculo->delete();

        return response()->json([
            'message' => 'Vehículo eliminado correctamente'
        ]);
    }

    public function porUsuario($usuarioId)
    {
        $vehiculos = Vehiculo::where('usuario_id', $usuarioId)
                            ->withCount('permisos')
                            ->orderBy('created_at', 'desc')
                            ->get();

        return response()->json($vehiculos);
    }

    public function buscarPorPatente($patente)
    {
        $vehiculo = Vehiculo::with(['usuario', 'permisos' => function($q) {
            $q->orderBy('año', 'desc');
        }])->where('patente', $patente)->first();

        if (!$vehiculo) {
            return response()->json([
                'error' => 'Vehículo no encontrado'
            ], 404);
        }

        return response()->json($vehiculo);
    }
}