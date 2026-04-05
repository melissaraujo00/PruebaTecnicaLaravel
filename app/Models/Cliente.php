<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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


    public function tipoDocumento(): BelongsTo
    {
        return $this->belongsTo(TipoDocumento::class, 'cod_tipo_documento', 'id_tipo_documento');
    }

    public function tipoContribuyente(): BelongsTo
    {
        return $this->belongsTo(TipoContribuyente::class, 'fk_id_tipo_contribuyente', 'id_tipo_contribuyente');
    }


    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'cod_departamento', 'id_departamento');
    }


    public function municipio(): BelongsTo
    {
        return $this->belongsTo(Municipio::class, 'cod_municipio', 'id_municipio');
    }

    public function actividadEconomica(): BelongsTo
    {
        return $this->belongsTo(ActividadEconomica::class, 'cod_actividad_economica', 'id_actividad_economica');
    }
}
