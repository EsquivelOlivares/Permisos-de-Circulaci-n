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
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #3b82f6; color: white; padding: 8px; text-align: left; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        .total { font-weight: bold; margin-top: 20px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $titulo }}</h1>
        <p>Período: {{ $desde }} al {{ $hasta }}</p>
    </div>

    <div class="fecha">
        Generado: {{ $fecha_generacion }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Folio</th>
                <th>Fecha Emisión</th>
                <th>Vence</th>
                <th>Vehículo</th>
                <th>Propietario</th>
                <th>Valor</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($permisos as $permiso)
            <tr>
                <td>{{ $permiso->folio }}</td>
                <td>{{ \Carbon\Carbon::parse($permiso->fecha_emision)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($permiso->fecha_vencimiento)->format('d-m-Y') }}</td>
                <td>{{ $permiso->vehiculo->patente }} - {{ $permiso->vehiculo->marca }} {{ $permiso->vehiculo->modelo }}</td>
                <td>{{ $permiso->usuario->nombre }} {{ $permiso->usuario->apellido }}</td>
                <td>${{ number_format($permiso->valor, 0, ',', '.') }}</td>
                <td>{{ $permiso->estado }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total: ${{ number_format($total, 0, ',', '.') }}
    </div>
</body>
</html>