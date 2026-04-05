<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departamento extends Model
{
    protected $table = 'venta_mh_departamento';

    protected $primaryKey = 'id_departamento';

    public $timestamps = false;

    protected $fillable = [
        'departamento',
        'cod_mh_departamento',
        'estado',
    ];


    public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class, 'cod_departamento', 'id_departamento');
    }
}
