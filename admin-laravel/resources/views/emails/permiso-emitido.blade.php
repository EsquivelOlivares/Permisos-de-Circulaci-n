<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Permiso de Circulación</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #3b82f6; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9fafb; padding: 30px; border-radius: 0 0 10px 10px; }
        .info { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .label { font-weight: bold; color: #555; }
        .valor { font-size: 24px; color: #10b981; font-weight: bold; text-align: center; margin: 20px 0; }
        .button { 
            display: inline-block; 
            background: #3b82f6; 
            color: white; 
            padding: 12px 30px; 
            text-decoration: none; 
            border-radius: 5px;
            margin-top: 20px;
        }
        .footer { text-align: center; margin-top: 30px; color: #999; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Permiso de Circulación</h1>
            <p>Folio: {{ $permiso->folio }}</p>
        </div>

        <div class="content">
            <h2>¡Hola {{ $usuario->nombre }}!</h2>
            <p>Tu permiso de circulación ha sido emitido correctamente.</p>

            <div class="info">
                <h3>Detalles del Permiso</h3>
                <p><span class="label">Vehículo:</span> {{ $permiso->vehiculo->marca }} {{ $permiso->vehiculo->modelo }} ({{ $permiso->vehiculo->patente }})</p>
                <p><span class="label">Año:</span> {{ $permiso->año }}</p>
                <p><span class="label">Fecha Emisión:</span> {{ \Carbon\Carbon::parse($permiso->fecha_emision)->format('d-m-Y') }}</p>
                <p><span class="label">Fecha Vencimiento:</span> {{ \Carbon\Carbon::parse($permiso->fecha_vencimiento)->format('d-m-Y') }}</p>
                
                <div class="valor">
                    ${{ number_format($permiso->valor, 0, ',', '.') }}
                </div>
            </div>

            <p>Puedes descargar tu permiso digital en el siguiente enlace:</p>
            
            <div style="text-align: center;">
                <a href="{{ url('/api/permisos/' . $permiso->id . '/pdf') }}" class="button">
                    Descargar Permiso PDF
                </a>
            </div>

            <p style="margin-top: 30px;">
                Este permiso es válido para circular en todo el territorio nacional.<br>
                Presenta este documento junto con tu código QR a las autoridades fiscalizadoras.
            </p>
        </div>

        <div class="footer">
            <p>Municipalidad de {{ $usuario->comuna ?? 'Santiago' }} - Sistema de Permisos de Circulación</p>
            <p>Este es un correo automático, por favor no responder.</p>
        </div>
    </div>
</body>
</html>