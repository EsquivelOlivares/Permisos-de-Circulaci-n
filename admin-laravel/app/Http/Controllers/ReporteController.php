<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Vehiculo;
use App\Models\Permiso;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    // Reporte de permisos por rango de fechas
    public function permisosPorFecha(Request $request)
    {
        $request->validate([
            'desde' => 'required|date',
            'hasta' => 'required|date|after_or_equal:desde',
        ]);

        $permisos = Permiso::with(['usuario', 'vehiculo'])
            ->whereBetween('fecha_emision', [$request->desde, $request->hasta])
            ->orderBy('fecha_emision')
            ->get();

        $total = $permisos->sum('valor');

        $data = [
            'titulo' => 'Reporte de Permisos por Fecha',
            'desde' => $request->desde,
            'hasta' => $request->hasta,
            'permisos' => $permisos,
            'total' => $total,
            'fecha_generacion' => now()->format('d-m-Y H:i:s')
        ];

        $pdf = Pdf::loadView('reportes.permisos', $data);
        
        return $pdf->download('permisos_' . $request->desde . '_' . $request->hasta . '.pdf');
    }

    // Reporte de recaudación por mes
    public function recaudacionPorMes(Request $request)
    {
        $año = $request->año ?? now()->year;

        $recaudacion = [];
        for ($mes = 1; $mes <= 12; $mes++) {
            $total = Permiso::whereYear('fecha_emision', $año)
                ->whereMonth('fecha_emision', $mes)
                ->sum('valor');

            $recaudacion[] = [
                'mes' => \Carbon\Carbon::create()->month($mes)->format('F'),
                'total' => $total
            ];
        }

        $data = [
            'titulo' => 'Reporte de Recaudación ' . $año,
            'año' => $año,
            'recaudacion' => $recaudacion,
            'total_anual' => collect($recaudacion)->sum('total'),
            'fecha_generacion' => now()->format('d-m-Y H:i:s')
        ];

        $pdf = Pdf::loadView('reportes.recaudacion', $data);
        
        return $pdf->download('recaudacion_' . $año . '.pdf');
    }

    // Reporte de vehículos por comuna
    public function vehiculosPorComuna()
    {
        $vehiculos = Vehiculo::with('usuario')
            ->get()
            ->groupBy('usuario.comuna')
            ->map(function ($items, $comuna) {
                return [
                    'comuna' => $comuna ?? 'Sin comuna',
                    'total' => $items->count(),
                    'vehiculos' => $items
                ];
            })
            ->values();

        $data = [
            'titulo' => 'Reporte de Vehículos por Comuna',
            'vehiculos_por_comuna' => $vehiculos,
            'total_vehiculos' => Vehiculo::count(),
            'fecha_generacion' => now()->format('d-m-Y H:i:s')
        ];

        $pdf = Pdf::loadView('reportes.vehiculos_comuna', $data);
        
        return $pdf->download('vehiculos_por_comuna.pdf');
    }

    // Reporte de usuarios con sus vehículos y permisos
    public function usuariosCompleto()
    {
        $usuarios = Usuario::with(['vehiculos', 'permisos'])
            ->orderBy('nombre')
            ->get();

        $data = [
            'titulo' => 'Reporte Completo de Usuarios',
            'usuarios' => $usuarios,
            'total_usuarios' => $usuarios->count(),
            'fecha_generacion' => now()->format('d-m-Y H:i:s')
        ];

        $pdf = Pdf::loadView('reportes.usuarios_completo', $data);
        
        return $pdf->download('usuarios_completo.pdf');
    }

    // Permiso individual (para descargar)
    public function permisoIndividual($id)
    {
        $permiso = Permiso::with(['usuario', 'vehiculo'])->findOrFail($id);

        $data = [
            'titulo' => 'Permiso de Circulación',
            'permiso' => $permiso,
            'fecha_generacion' => now()->format('d-m-Y H:i:s')
        ];

        $pdf = Pdf::loadView('reportes.permiso_individual', $data);
        
        return $pdf->download('permiso_' . $permiso->folio . '.pdf');
    }
}