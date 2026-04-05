<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Municipio extends Model
{
    protected $table = 'venta_mh_municipio';

    protected $primaryKey = 'id_municipio';

    public $timestamps = false;

    protected $fillable = [
        'municipio',
        'cod_mh_departamento',
        'estado',
    ];


    public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class, 'cod_municipio', 'id_municipio');
    }
}
