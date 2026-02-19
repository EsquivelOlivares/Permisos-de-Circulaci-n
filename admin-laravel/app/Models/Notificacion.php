<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    use HasFactory;

    protected $table = 'notificaciones';
    
    protected $fillable = [
        'usuario_id',
        'titulo',
        'mensaje',
        'tipo',
        'icono',
        'leida',
        'accion_url',
        'accion_texto',
        'fecha_programada'
    ];

    protected $casts = [
        'leida' => 'boolean',
        'fecha_programada' => 'datetime'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function scopeNoLeidas($query)
    {
        return $query->where('leida', false);
    }

    public function scopeProgramadas($query)
    {
        return $query->whereNotNull('fecha_programada')
                     ->where('fecha_programada', '<=', now());
    }
}