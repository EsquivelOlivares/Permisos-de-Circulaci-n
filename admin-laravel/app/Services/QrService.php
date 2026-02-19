<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrService
{
    public function generarQrPermiso($permiso)
    {
        $data = [
            'folio' => $permiso->folio,
            'patente' => $permiso->vehiculo->patente,
            'rut' => $permiso->usuario->rut,
            'nombre' => $permiso->usuario->nombre . ' ' . $permiso->usuario->apellido,
            'fecha_emision' => $permiso->fecha_emision->format('Y-m-d'),
            'fecha_vencimiento' => $permiso->fecha_vencimiento->format('Y-m-d'),
            'valor' => $permiso->valor,
            'estado' => $permiso->estado
        ];

        $jsonData = json_encode($data, JSON_UNESCAPED_UNICODE);
        
        // Generar QR como string base64
        $qrCode = base64_encode(QrCode::format('png')
            ->size(200)
            ->margin(1)
            ->errorCorrection('H')
            ->generate($jsonData));

        return $qrCode;
    }

    public function generarQrVerificacion($permiso)
    {
        $url = url("/api/permisos/verificar/{$permiso->folio}");
        
        return base64_encode(QrCode::format('png')
            ->size(150)
            ->margin(1)
            ->generate($url));
    }
}