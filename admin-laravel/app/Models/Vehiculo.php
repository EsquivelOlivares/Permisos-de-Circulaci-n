<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    use HasFactory;

    protected $table = 'vehiculos';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'patente', 'marca', 'modelo', 'año', 'tipo', 'color',
        'numero_motor', 'numero_chasis', 'avaluo_fiscal', 'usuario_id'
    ];

    protected $casts = [
        'año' => 'integer',
        'avaluo_fiscal' => 'decimal:0',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function permisos()
    {
        return $this->hasMany(Permiso::class, 'vehiculo_id');
    }
}