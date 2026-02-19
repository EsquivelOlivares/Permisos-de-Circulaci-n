<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }}</title>
    <style>
        body { font-family: sans-serif; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #3b82f6; padding-bottom: 20px; margin-bottom: 20px; }
        .header h1 { color: #333; margin: 0; }
        .folio { font-size: 24px; color: #3b82f6; margin: 10px 0; }
        .info-box { 
            border: 2px solid #e2e8f0; 
            border-radius: 10px; 
            padding: 20px; 
            margin-bottom: 20px;
        }
        .info-title { 
            background: #3b82f6; 
            color: white; 
            padding: 8px 15px; 
            margin: -20px -20px 20px -20px;
            border-radius: 8px 8px 0 0;
            font-weight: bold;
        }
        .row { display: flex; margin-bottom: 10px; }
        .label { width: 150px; font-weight: bold; color: #555; }
        .value { flex: 1; }
        .valor { font-size: 20px; color: #10b981; font-weight: bold; text-align: right; margin-top: 20px; }
        .qr { text-align: center; margin-top: 30px; }
        .footer { text-align: center; margin-top: 30px; color: #999; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>MUNICIPALIDAD DE {{ $permiso->usuario->comuna ?? 'SANTIAGO' }}</h1>
            <h2>Permiso de Circulación</h2>
            <div class="folio">{{ $permiso->folio }}</div>
        </div>

        <div class="info-box">
            <div class="info-title">DATOS DEL VEHÍCULO</div>
            <div class="row">
                <div class="label">Patente:</div>
                <div class="value">{{ $permiso->vehiculo->patente }}</div>
            </div>
            <div class="row">
                <div class="label">Marca/Modelo:</div>
                <div class="value">{{ $permiso->vehiculo->marca }} {{ $permiso->vehiculo->modelo }}</div>
            </div>
            <div class="row">
                <div class="label">Año:</div>
                <div class="value">{{ $permiso->vehiculo->año }}</div>
            </div>
            <div class="row">
                <div class="label">Color:</div>
                <div class="value">{{ $permiso->vehiculo->color ?? 'No especificado' }}</div>
            </div>
            <div class="row">
                <div class="label">N° Motor:</div>
                <div class="value">{{ $permiso->vehiculo->numero_motor ?? 'N/A' }}</div>
            </div>
            <div class="row">
                <div class="label">N° Chasis:</div>
                <div class="value">{{ $permiso->vehiculo->numero_chasis ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="info-box">
            <div class="info-title">DATOS DEL PROPIETARIO</div>
            <div class="row">
                <div class="label">RUT:</div>
                <div class="value">{{ $permiso->usuario->rut }}</div>
            </div>
            <div class="row">
                <div class="label">Nombre:</div>
                <div class="value">{{ $permiso->usuario->nombre }} {{ $permiso->usuario->apellido }}</div>
            </div>
            <div class="row">
                <div class="label">Dirección:</div>
                <div class="value">{{ $permiso->usuario->direccion ?? 'No registrada' }}</div>
            </div>
            <div class="row">
                <div class="label">Comuna:</div>
                <div class="value">{{ $permiso->usuario->comuna ?? 'No registrada' }}</div>
            </div>
        </div>

        <div class="info-box">
            <div class="info-title">DETALLE DEL PERMISO</div>
            <div class="row">
                <div class="label">Período:</div>
                <div class="value">{{ $permiso->año }}</div>
            </div>
            <div class="row">
                <div class="label">Fecha Emisión:</div>
                <div class="value">{{ \Carbon\Carbon::parse($permiso->fecha_emision)->format('d-m-Y') }}</div>
            </div>
            <div class="row">
                <div class="label">Fecha Vencimiento:</div>
                <div class="value">{{ \Carbon\Carbon::parse($permiso->fecha_vencimiento)->format('d-m-Y') }}</div>
            </div>
            <div class="row">
                <div class="label">Estado:</div>
                <div class="value">{{ strtoupper($permiso->estado) }}</div>
            </div>
            <div class="valor">
                VALOR: ${{ number_format($permiso->valor, 0, ',', '.') }}
            </div>
        </div>

        <div class="qr">
            {{-- Aquí iría el código QR --}}
            <div style="width: 100px; height: 100px; background: #eee; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                QR
            </div>
            <p style="margin-top: 5px; font-size: 10px;">Escanee para verificar</p>
        </div>

        <div class="footer">
            Este documento es válido para circular en todo el territorio nacional.
            Generado el: {{ $fecha_generacion }}
        </div>
    </div>
</body>
</html>