<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\ReporteController;
use App\Models\Permiso;
use App\Http\Controllers\NotificacionController;



Route::get('/test', function() {
    return response()->json(['message' => 'API funcionando!']);
});

Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/perfil', [AuthController::class, 'perfil']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/resumen', [DashboardController::class, 'resumen']);
    
    // Aquí irán las rutas de CRUD
});

Route::apiResource('usuarios', UsuarioController::class);

Route::apiResource('vehiculos', VehiculoController::class);
Route::get('vehiculos/usuario/{usuarioId}', [VehiculoController::class, 'porUsuario']);
Route::get('vehiculos/patente/{patente}', [VehiculoController::class, 'buscarPorPatente']);

Route::apiResource('permisos', PermisoController::class);
Route::put('permisos/{id}/anular', [PermisoController::class, 'anular']);
Route::get('permisos/vehiculo/{vehiculoId}', [PermisoController::class, 'porVehiculo']);
Route::get('permisos/vehiculo/{vehiculoId}/vigente', [PermisoController::class, 'vigente']);

Route::prefix('reportes')->group(function () {
    Route::get('permisos-fecha', [ReporteController::class, 'permisosPorFecha']);
    Route::get('recaudacion-mes/{año?}', [ReporteController::class, 'recaudacionPorMes']);
    Route::get('vehiculos-comuna', [ReporteController::class, 'vehiculosPorComuna']);
    Route::get('usuarios-completo', [ReporteController::class, 'usuariosCompleto']);
    Route::get('permiso/{id}', [ReporteController::class, 'permisoIndividual']);
});

Route::get('permisos/verificar/{folio}', function($folio) {
    $permiso = Permiso::with(['vehiculo', 'usuario'])
        ->where('folio', $folio)
        ->first();
    
    if (!$permiso) {
        return response()->json(['error' => 'Permiso no encontrado'], 404);
    }
    
    $hoy = now();
    $vigente = $permiso->estado === 'vigente' && $permiso->fecha_vencimiento >= $hoy;
    
    return response()->json([
        'valido' => $vigente,
        'permiso' => [
            'folio' => $permiso->folio,
            'patente' => $permiso->vehiculo->patente,
            'propietario' => $permiso->usuario->nombre . ' ' . $permiso->usuario->apellido,
            'fecha_vencimiento' => $permiso->fecha_vencimiento->format('d-m-Y'),
            'estado' => $permiso->estado
        ]
    ]);
})->name('verificar.permiso');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notificaciones', [NotificacionController::class, 'index']);
    Route::put('/notificaciones/{id}/leer', [NotificacionController::class, 'marcarLeida']);
    Route::put('/notificaciones/leer-todas', [NotificacionController::class, 'marcarTodasLeidas']);
});

// Ruta para cron (puede ser sin autenticación o con token específico)
Route::post('/notificaciones/generar-recordatorios', [NotificacionController::class, 'generarRecordatoriosVencimiento']);