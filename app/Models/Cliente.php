<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'venta_catalogo_cliente';
    protected $primaryKey = 'id_catalogo_cliente';

    protected $fillable = [
        'tipo_cliente',
        'cod_tipo_documento',
        'dui_nit',
        'nrc',
        'nombre',
        'nombre_comercial',
        'telefono',
        'correo',
        'direccion',
        'ciudad',
        'cod_actividad_economica',
        'cod_departamento',
        'cod_municipio',
        'fk_id_tipo_contribuyente',
        'tipo_persona',
        'fk_id_pais',
        'descripcion_adicional'
    ];
}
