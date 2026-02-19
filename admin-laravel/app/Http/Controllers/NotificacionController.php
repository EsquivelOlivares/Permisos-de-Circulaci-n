<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use App\Models\Usuario;
use App\Models\Permiso;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotificacionController extends Controller
{
    // Obtener notificaciones de un usuario
    public function index(Request $request)
    {
        $usuarioId = $request->user()->id;
        
        $notificaciones = Notificacion::where('usuario_id', $usuarioId)
                                      ->orderBy('created_at', 'desc')
                                      ->limit(50)
                                      ->get();
        
        $noLeidas = $notificaciones->where('leida', false)->count();
        
        return response()->json([
            'notificaciones' => $notificaciones,
            'no_leidas' => $noLeidas
        ]);
    }

    // Marcar como leída
    public function marcarLeida($id)
    {
        $notificacion = Notificacion::findOrFail($id);
        $notificacion->update(['leida' => true]);
        
        return response()->json(['message' => 'Notificación marcada como leída']);
    }

    // Marcar todas como leídas
    public function marcarTodasLeidas(Request $request)
    {
        Notificacion::where('usuario_id', $request->user()->id)
                    ->where('leida', false)
                    ->update(['leida' => true]);
        
        return response()->json(['message' => 'Todas las notificaciones marcadas como leídas']);
    }

    // Crear notificación programada (recordatorio)
    public function crearRecordatorio(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'titulo' => 'required|string',
            'mensaje' => 'required|string',
            'fecha_programada' => 'required|date',
            'tipo' => 'required|in:info,success,warning,danger'
        ]);

        $notificacion = Notificacion::create([
            'usuario_id' => $request->usuario_id,
            'titulo' => $request->titulo,
            'mensaje' => $request->mensaje,
            'tipo' => $request->tipo,
            'icono' => $request->icono ?? $this->getIconoPorTipo($request->tipo),
            'fecha_programada' => $request->fecha_programada,
            'accion_url' => $request->accion_url,
            'accion_texto' => $request->accion_texto
        ]);

        return response()->json([
            'message' => 'Recordatorio creado correctamente',
            'notificacion' => $notificacion
        ], 201);
    }

    // Comando para generar recordatorios de vencimiento (para programar en cron)
    public function generarRecordatoriosVencimiento()
    {
        $hoy = Carbon::now();
        $proximoMes = $hoy->copy()->addMonth();
        
        // Buscar permisos que vencen en el próximo mes
        $permisos = \App\Models\Permiso::with(['usuario', 'vehiculo'])
                    ->where('estado', 'vigente')
                    ->whereBetween('fecha_vencimiento', [$hoy, $proximoMes])
                    ->get();

        foreach ($permisos as $permiso) {
            $diasRestantes = $hoy->diffInDays($permiso->fecha_vencimiento);
            
            Notificacion::create([
                'usuario_id' => $permiso->usuario_id,
                'titulo' => 'Permiso próximo a vencer',
                'mensaje' => "Tu permiso del vehículo {$permiso->vehiculo->patente} vence en {$diasRestantes} días.",
                'tipo' => $diasRestantes <= 7 ? 'danger' : 'warning',
                'icono' => $diasRestantes <= 7 ? 'bi-exclamation-triangle' : 'bi-bell',
                'accion_url' => "/permisos/{$permiso->id}",
                'accion_texto' => 'Ver permiso'
            ]);
        }

        return response()->json([
            'message' => 'Recordatorios generados',
            'total' => $permisos->count()
        ]);
    }

    private function getIconoPorTipo($tipo)
    {
        return match($tipo) {
            'success' => 'bi-check-circle',
            'warning' => 'bi-exclamation-triangle',
            'danger' => 'bi-x-circle',
            default => 'bi-info-circle'
        };
    }
}