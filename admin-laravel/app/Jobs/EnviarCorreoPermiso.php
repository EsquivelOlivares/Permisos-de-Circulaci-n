<?php

namespace App\Jobs;

use App\Models\Permiso;
use App\Models\Usuario;
use App\Mail\PermisoEmitido;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EnviarCorreoPermiso implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    public $permiso;
    public $usuario;
    public $tipo;

    /**
     * Create a new job instance.
     */
    public function __construct(Permiso $permiso, Usuario $usuario, $tipo = 'emitido')
    {
        $this->permiso = $permiso;
        $this->usuario = $usuario;
        $this->tipo = $tipo;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Mail::to($this->usuario->email)
                ->send(new PermisoEmitido($this->permiso, $this->usuario));
            
            Log::info('Correo enviado', [
                'email' => $this->usuario->email,
                'folio' => $this->permiso->folio,
                'tipo' => $this->tipo
            ]);
        } catch (\Exception $e) {
            Log::error('Error enviando correo', [
                'error' => $e->getMessage(),
                'email' => $this->usuario->email,
                'folio' => $this->permiso->folio
            ]);
            
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Job de correo falló después de reintentos', [
            'error' => $exception->getMessage(),
            'folio' => $this->permiso->folio,
            'email' => $this->usuario->email
        ]);
    }
}