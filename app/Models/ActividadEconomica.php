<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActividadEconomica extends Model
{
    protected $table = 'venta_mh_actividad_economica';

    protected $primaryKey = 'id_actividad_economica';

    public $timestamps = false;

    protected $fillable = [
        'actividad_economica',
        'cod_actividad_economica',
        'estado',
    ];

     public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class, 'cod_actividad_economica', 'id_actividad_economica');
    }
}
