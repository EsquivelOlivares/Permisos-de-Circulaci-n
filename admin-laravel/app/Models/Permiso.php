<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    use HasFactory;

    protected $table = 'permisos';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'folio', 'año', 'fecha_emision', 'fecha_vencimiento',
        'valor', 'estado', 'codigo_qr', 'usuario_id', 'vehiculo_id'
    ];

    protected $casts = [
        'año' => 'integer',
        'valor' => 'decimal:0',
        'fecha_emision' => 'date',
        'fecha_vencimiento' => 'date',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_id');
    }
}