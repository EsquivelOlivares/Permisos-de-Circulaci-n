<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Panel de Reportes</span>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Reportes Disponibles</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Selecciona el reporte que deseas generar:</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Reporte de Permisos por Fecha -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">📄 Permisos por Fecha</h5>
                    </div>
                    <div class="card-body">
                        <p>Genera un reporte de todos los permisos emitidos en un rango de fechas.</p>
                        <form action="/api/reportes/permisos-fecha" method="GET" target="_blank">
                            <input type="hidden" name="token" value="{{ request()->token }}">
                            <div class="mb-3">
                                <label class="form-label">Desde:</label>
                                <input type="date" name="desde" class="form-control" required value="{{ date('Y-m-01') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hasta:</label>
                                <input type="date" name="hasta" class="form-control" required value="{{ date('Y-m-d') }}">
                            </div>
                            <button type="submit" class="btn btn-info w-100">
                                <i class="bi bi-file-pdf"></i> Generar PDF
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Reporte de Recaudación -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0">💰 Recaudación por Mes</h5>
                    </div>
                    <div class="card-body">
                        <p>Genera un reporte de recaudación mensual para un año específico.</p>
                        <form action="/api/reportes/recaudacion-mes" method="GET" target="_blank">
                            <input type="hidden" name="token" value="{{ request()->token }}">
                            <div class="mb-3">
                                <label class="form-label">Año:</label>
                                <select name="año" class="form-select" required>
                                    @for($i = 2020; $i <= date('Y')+1; $i++)
                                        <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="bi bi-file-pdf"></i> Generar PDF
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Reporte de Vehículos por Comuna -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">🚗 Vehículos por Comuna</h5>
                    </div>
                    <div class="card-body">
                        <p>Genera un reporte de todos los vehículos agrupados por comuna.</p>
                        <form action="/api/reportes/vehiculos-comuna" method="GET" target="_blank">
                            <input type="hidden" name="token" value="{{ request()->token }}">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-file-pdf"></i> Generar PDF
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Reporte de Usuarios Completo -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">👥 Usuarios Completo</h5>
                    </div>
                    <div class="card-body">
                        <p>Genera un reporte completo de todos los usuarios con sus vehículos y permisos.</p>
                        <form action="/api/reportes/usuarios-completo" method="GET" target="_blank">
                            <input type="hidden" name="token" value="{{ request()->token }}">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-file-pdf"></i> Generar PDF
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Buscar Permiso por ID -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">🔍 Permiso Individual</h5>
                    </div>
                    <div class="card-body">
                        <p>Genera el PDF de un permiso específico ingresando su ID.</p>
                        <form action="/api/reportes/permiso" method="GET" target="_blank">
                            <input type="hidden" name="token" value="{{ request()->token }}">
                            <div class="mb-3">
                                <label class="form-label">ID del Permiso:</label>
                                <input type="number" name="id" class="form-control" required placeholder="Ej: 1, 2, 3...">
                            </div>
                            <button type="submit" class="btn btn-secondary w-100">
                                <i class="bi bi-file-pdf"></i> Generar PDF
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Ver QR de Permiso -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">📱 Ver Código QR</h5>
                    </div>
                    <div class="card-body">
                        <p>Visualiza el código QR de un permiso específico.</p>
                        <form action="/api/permisos" method="GET" target="_blank">
                            <input type="hidden" name="token" value="{{ request()->token }}">
                            <div class="mb-3">
                                <label class="form-label">ID del Permiso:</label>
                                <input type="number" name="id" class="form-control" required placeholder="Ej: 1, 2, 3...">
                            </div>
                            <button type="submit" class="btn btn-dark w-100">
                                <i class="bi bi-qr-code"></i> Ver QR
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">⚠️ Nota</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">Los reportes se abrirán en una nueva pestaña. Si no se genera el PDF, verifica que el token sea válido.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>