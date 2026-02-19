<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Vehiculo;
use App\Models\Permiso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = now();
        $inicioMes = now()->startOfMonth();
        $inicioAno = now()->startOfYear();
        
        // Estadísticas generales
        $stats = [
            'total_usuarios' => Usuario::count(),
            'usuarios_activos' => Usuario::where('activo', true)->count(),
            'total_vehiculos' => Vehiculo::count(),
            'total_permisos' => Permiso::count(),
            
            // Permisos por estado
            'permisos_vigentes' => Permiso::where('estado', 'vigente')
                                        ->where('fecha_vencimiento', '>=', $hoy)
                                        ->count(),
            'permisos_vencidos' => Permiso::where('estado', 'vencido')
                                        ->orWhere('fecha_vencimiento', '<', $hoy)
                                        ->count(),
            'permisos_anulados' => Permiso::where('estado', 'anulado')->count(),
            
            // Recaudación
            'recaudacion_mes' => Permiso::where('estado', 'vigente')
                                        ->whereMonth('fecha_emision', $hoy->month)
                                        ->whereYear('fecha_emision', $hoy->year)
                                        ->sum('valor'),
            'recaudacion_ano' => Permiso::where('estado', 'vigente')
                                        ->whereYear('fecha_emision', $hoy->year)
                                        ->sum('valor'),
            
            // Nuevos registros
            'nuevos_usuarios_mes' => Usuario::whereMonth('created_at', $hoy->month)
                                        ->whereYear('created_at', $hoy->year)
                                        ->count(),
            'nuevos_vehiculos_mes' => Vehiculo::whereMonth('created_at', $hoy->month)
                                        ->whereYear('created_at', $hoy->year)
                                        ->count(),
        ];

        // Gráfico: Permisos por mes (últimos 6 meses)
        $permisosPorMes = [];
        for ($i = 5; $i >= 0; $i--) {
            $mes = $hoy->copy()->subMonths($i);
            $count = Permiso::whereMonth('fecha_emision', $mes->month)
                            ->whereYear('fecha_emision', $mes->year)
                            ->count();
            
            $permisosPorMes[] = [
                'mes' => $mes->format('M Y'),
                'total' => $count
            ];
        }

        // Gráfico: Recaudación por mes (últimos 6 meses)
        $recaudacionPorMes = [];
        for ($i = 5; $i >= 0; $i--) {
            $mes = $hoy->copy()->subMonths($i);
            $total = Permiso::whereMonth('fecha_emision', $mes->month)
                            ->whereYear('fecha_emision', $mes->year)
                            ->sum('valor');
            
            $recaudacionPorMes[] = [
                'mes' => $mes->format('M Y'),
                'total' => $total
            ];
        }

        // Top 5 usuarios con más vehículos
        $topUsuarios = Usuario::withCount('vehiculos')
                            ->orderBy('vehiculos_count', 'desc')
                            ->limit(5)
                            ->get();

        // Permisos próximos a vencer (próximos 30 días)
        $proximosVencer = Permiso::with(['vehiculo', 'usuario'])
                                ->where('estado', 'vigente')
                                ->whereBetween('fecha_vencimiento', [$hoy, $hoy->copy()->addDays(30)])
                                ->orderBy('fecha_vencimiento')
                                ->limit(10)
                                ->get();

        return response()->json([
            'stats' => $stats,
            'graficos' => [
                'permisos_por_mes' => $permisosPorMes,
                'recaudacion_por_mes' => $recaudacionPorMes
            ],
            'top_usuarios' => $topUsuarios,
            'proximos_vencer' => $proximosVencer
        ]);
    }

    public function resumen()
    {
        $hoy = now();
        
        return response()->json([
            'total_usuarios' => Usuario::count(),
            'total_vehiculos' => Vehiculo::count(),
            'permisos_vigentes' => Permiso::where('estado', 'vigente')->count(),
            'recaudacion_hoy' => Permiso::whereDate('fecha_emision', $hoy)->sum('valor'),
        ]);
    }
}