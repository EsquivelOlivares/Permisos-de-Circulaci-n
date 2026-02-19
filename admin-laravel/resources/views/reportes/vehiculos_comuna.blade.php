<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { color: #333; font-size: 18px; }
        .fecha { color: #666; font-size: 10px; margin-bottom: 20px; }
        .comuna-section { margin-bottom: 30px; }
        .comuna-title { background: #f59e0b; color: white; padding: 8px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f5f9; color: #333; padding: 6px; text-align: left; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        .total-general { font-weight: bold; margin-top: 20px; text-align: right; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $titulo }}</h1>
    </div>

    <div class="fecha">
        Generado: {{ $fecha_generacion }}
    </div>

    @foreach($vehiculos_por_comuna as $comuna)
    <div class="comuna-section">
        <div class="comuna-title">
            <strong>{{ $comuna['comuna'] }}</strong> - Total: {{ $comuna['total'] }} vehículos
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Patente</th>
                    <th>Marca/Modelo</th>
                    <th>Año</th>
                    <th>Propietario</th>
                    <th>Avalúo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($comuna['vehiculos'] as $vehiculo)
                <tr>
                    <td>{{ $vehiculo->patente }}</td>
                    <td>{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</td>
                    <td>{{ $vehiculo->año }}</td>
                    <td>{{ $vehiculo->usuario->nombre }} {{ $vehiculo->usuario->apellido }}</td>
                    <td>${{ number_format($vehiculo->avaluo_fiscal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach

    <div class="total-general">
        Total General de Vehículos: {{ $total_vehiculos }}
    </div>
</body>
</html>