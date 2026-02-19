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
        th { background: #10b981; color: white; padding: 8px; text-align: left; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        .total { font-weight: bold; margin-top: 20px; text-align: right; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $titulo }}</h1>
    </div>

    <div class="fecha">
        Generado: {{ $fecha_generacion }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Mes</th>
                <th>Recaudación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recaudacion as $item)
            <tr>
                <td>{{ $item['mes'] }}</td>
                <td>${{ number_format($item['total'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Anual ({{ $año }}): ${{ number_format($total_anual, 0, ',', '.') }}
    </div>
</body>
</html>