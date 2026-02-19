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
        .usuario-card { 
            border: 1px solid #ddd; 
            margin-bottom: 20px; 
            padding: 15px;
            border-radius: 5px;
        }
        .usuario-header { 
            background: #3b82f6; 
            color: white; 
            padding: 8px; 
            margin: -15px -15px 15px -15px;
            border-radius: 5px 5px 0 0;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f1f5f9; color: #333; padding: 6px; text-align: left; }
        td { padding: 6px; border-bottom: 1px solid #eee; }
        .subtitle { font-weight: bold; margin: 10px 0 5px 0; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $titulo }}</h1>
    </div>

    <div class="fecha">
        Generado: {{ $fecha_generacion }}
    </div>

    @foreach($usuarios as $usuario)
    <div class="usuario-card">
        <div class="usuario-header">
            <strong>{{ $usuario->nombre }} {{ $usuario->apellido }}</strong> - {{ $usuario->rut }}
        </div>

        <p><strong>Email:</strong> {{ $usuario->email }}</p>
        <p><strong>Teléfono:</strong> {{ $usuario->telefono ?? 'No registrado' }}</p>
        <p><strong>Dirección:</strong> {{ $usuario->direccion ?? 'No registrada' }}, {{ $usuario->comuna ?? 'Sin comuna' }}</p>
        <p><strong>Rol:</strong> {{ $usuario->role }}</p>

        @if($usuario->vehiculos->count() > 0)
        <div class="subtitle">Vehículos ({{ $usuario->vehiculos->count() }})</div>
        <table>
            <thead>
                <tr>
                    <th>Patente</th>
                    <th>Marca/Modelo</th>
                    <th>Año</th>
                    <th>Avalúo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuario->vehiculos as $vehiculo)
                <tr>
                    <td>{{ $vehiculo->patente }}</td>
                    <td>{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</td>
                    <td>{{ $vehiculo->año }}</td>
                    <td>${{ number_format($vehiculo->avaluo_fiscal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if($usuario->permisos->count() > 0)
        <div class="subtitle">Permisos ({{ $usuario->permisos->count() }})</div>
        <table>
            <thead>
                <tr>
                    <th>Año</th>
                    <th>Folio</th>
                    <th>Vehículo</th>
                    <th>Valor</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuario->permisos as $permiso)
                <tr>
                    <td>{{ $permiso->año }}</td>
                    <td>{{ $permiso->folio }}</td>
                    <td>{{ $permiso->vehiculo->patente ?? 'N/A' }}</td>
                    <td>${{ number_format($permiso->valor, 0, ',', '.') }}</td>
                    <td>{{ $permiso->estado }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    @endforeach

    <div style="text-align: right; margin-top: 20px;">
        <strong>Total de Usuarios: {{ $total_usuarios }}</strong>
    </div>
</body>
</html>