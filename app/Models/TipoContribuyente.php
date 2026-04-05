<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoContribuyente extends Model
{
    protected $table = 'venta_mh_tipo_contribuyente';

    protected $primaryKey = 'id_tipo_contribuyente';

    public $timestamps = false;

    protected $fillable = [
        'tipo_contribuyente',
        'estado',
    ];


    public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class, 'fk_id_tipo_contribuyente', 'id_tipo_contribuyente');
    }
}
