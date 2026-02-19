<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\NotificacionController;

class GenerarRecordatorios extends Command
{
    protected $signature = 'notificaciones:generar-recordatorios';
    protected $description = 'Genera recordatorios de permisos próximos a vencer';

    public function handle(NotificacionController $controller)
    {
        $this->info('Generando recordatorios...');
        
        $resultado = $controller->generarRecordatoriosVencimiento();
        
        $this->info('Recordatorios generados: ' . $resultado->getData()->total);
    }
}