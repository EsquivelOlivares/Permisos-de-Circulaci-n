<?php

namespace App\Http\Controllers;
use App\Services\QrService;

use App\Models\Permiso;
use App\Models\Vehiculo;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Jobs\EnviarCorreoPermiso;

class PermisoController extends Controller
{
    public function index(Request $request)
    {
        $query = Permiso::with([
            'usuario' => function($q) {
                $q->select('id', 'rut', 'nombre', 'apellido');
            },
            'vehiculo' => function($q) {
                $q->select('id', 'patente', 'marca', 'modelo');
            }
        ]);

        // Filtros
        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('año')) {
            $query->where('año', $request->año);
        }

        if ($request->has('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->has('vehiculo_id')) {
            $query->where('vehiculo_id', $request->vehiculo_id);
        }

        // Fechas
        if ($request->has('desde')) {
            $query->whereDate('fecha_emision', '>=', $request->desde);
        }

        if ($request->has('hasta')) {
            $query->whereDate('fecha_emision', '<=', $request->hasta);
        }

        $permisos = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json($permisos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehiculo_id' => 'required|exists:vehiculos,id',
            'usuario_id' => 'required|exists:usuarios,id',
            'año' => 'required|integer|min:2020|max:' . (date('Y') + 1),
            'valor' => 'required|numeric|min:0'
        ]);

        // Verificar que el vehículo existe y pertenece al usuario
        $vehiculo = Vehiculo::findOrFail($request->vehiculo_id);
        if ($vehiculo->usuario_id != $request->usuario_id) {
            return response()->json([
                'error' => 'El vehículo no pertenece al usuario especificado'
            ], 400);
        }

        // Verificar que no exista un permiso para el mismo año
        $existe = Permiso::where('vehiculo_id', $request->vehiculo_id)
                        ->where('año', $request->año)
                        ->exists();

        if ($existe) {
            return response()->json([
                'error' => 'Ya existe un permiso para este vehículo en el año ' . $request->año
            ], 400);
        }

        // ===== OBTENER USUARIO =====
        $usuario = Usuario::findOrFail($request->usuario_id);
        // ===== FIN =====

        // Generar folio único
        $folio = 'PC-' . $request->año . '-' . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

        // Calcular fecha de vencimiento (31 de marzo del año siguiente)
        $fechaVencimiento = ($request->año + 1) . '-03-31';

        $permiso = Permiso::create([
            'folio' => $folio,
            'año' => $request->año,
            'fecha_emision' => now(),
            'fecha_vencimiento' => $fechaVencimiento,
            'valor' => $request->valor,
            'estado' => 'vigente',
            'usuario_id' => $request->usuario_id,
            'vehiculo_id' => $request->vehiculo_id
        ]);

        // ===== GENERAR QR =====
        $qrService = app(QrService::class);
        $qrCode = $qrService->generarQrPermiso($permiso);
        $permiso->codigo_qr = $qrCode;
        $permiso->save();
        // ===== FIN QR =====

        // ===== DESPACHAR JOB PARA CORREO =====
        EnviarCorreoPermiso::dispatch($permiso, $usuario)->delay(now()->addSeconds(5));
        // ===== FIN JOB =====

        return response()->json([
            'message' => 'Permiso emitido correctamente. Se enviará un correo de confirmación.',
            'permiso' => $permiso->load(['usuario', 'vehiculo'])
        ], 201);
    }

    public function show($id)
    {
        $permiso = Permiso::with([
            'usuario',
            'vehiculo' => function($q) {
                $q->with('usuario:id,nombre,apellido,rut');
            }
        ])->findOrFail($id);

        return response()->json($permiso);
    }

    public function update(Request $request, $id)
    {
        $permiso = Permiso::findOrFail($id);

        // Solo admin puede actualizar permisos
        $request->validate([
            'estado' => 'sometimes|in:vigente,vencido,anulado',
            'valor' => 'sometimes|numeric|min:0'
        ]);

        $permiso->update($request->only(['estado', 'valor']));

        return response()->json([
            'message' => 'Permiso actualizado correctamente',
            'permiso' => $permiso->fresh(['usuario', 'vehiculo'])
        ]);
    }

    public function destroy($id)
    {
        $permiso = Permiso::findOrFail($id);
        
        // Solo se puede eliminar si está anulado o vencido
        if ($permiso->estado === 'vigente') {
            return response()->json([
                'error' => 'No se puede eliminar un permiso vigente. Primero debe anularlo.'
            ], 400);
        }

        $permiso->delete();

        return response()->json([
            'message' => 'Permiso eliminado correctamente'
        ]);
    }

    public function anular($id)
    {
        $permiso = Permiso::findOrFail($id);

        if ($permiso->estado !== 'vigente') {
            return response()->json([
                'error' => 'Solo se pueden anular permisos vigentes'
            ], 400);
        }

        $permiso->update(['estado' => 'anulado']);

        return response()->json([
            'message' => 'Permiso anulado correctamente',
            'permiso' => $permiso
        ]);
    }

    public function porVehiculo($vehiculoId)
    {
        $permisos = Permiso::where('vehiculo_id', $vehiculoId)
                          ->orderBy('año', 'desc')
                          ->get();

        return response()->json($permisos);
    }

    public function vigente($vehiculoId)
    {
        $permiso = Permiso::where('vehiculo_id', $vehiculoId)
                          ->where('estado', 'vigente')
                          ->whereDate('fecha_vencimiento', '>=', now())
                          ->first();

        if (!$permiso) {
            return response()->json([
                'error' => 'No hay permiso vigente para este vehículo'
            ], 404);
        }

        return response()->json($permiso);
    }

    public function generarQr($id, QrService $qrService)
    {
        $permiso = Permiso::with(['usuario', 'vehiculo'])->findOrFail($id);
        
        $qrData = [
            'qr_permiso' => $qrService->generarQrPermiso($permiso),
            'qr_verificacion' => $qrService->generarQrVerificacion($permiso),
            'folio' => $permiso->folio,
            'patente' => $permiso->vehiculo->patente
        ];
        
        return response()->json($qrData);
    }
}