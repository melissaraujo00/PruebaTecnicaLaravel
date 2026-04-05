<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Cambia según tu lógica de permisos
    }

    public function rules(): array
    {
        return [
            'tipo_cliente' => 'required|integer|in:1,2,3,4',
            'cod_tipo_documento' => 'nullable|integer|exists:venta_mh_tipo_documento,id_tipo_documento',
            'dui_nit' => 'required|string|max:255|unique:venta_catalogo_cliente,dui_nit',
            'nrc' => 'nullable|string|max:255',
            'nombre' => 'required|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:255',
            'cod_actividad_economica' => 'nullable|integer|exists:venta_mh_actividad_economica,id_actividad_economica',
            'fk_id_tipo_contribuyente' => 'nullable|integer|exists:venta_mh_tipo_contribuyente,id_tipo_contribuyente',
            'tipo_persona' => 'nullable|integer|in:1,2',
            'cod_departamento' => 'nullable|integer|exists:venta_mh_departamento,id_departamento',
            'cod_municipio' => 'nullable|integer|exists:venta_mh_municipio,id_municipio',
            'descripcion_adicional' => 'nullable|string',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'tipo_cliente.required' => 'Debe seleccionar un tipo de cliente.',
            'dui_nit.required' => 'El número de documento es obligatorio.',
            'dui_nit.unique' => 'Este número de documento ya está registrado.',
            'nombre.required' => 'El nombre o razón social es obligatorio.',
            'correo.email' => 'El correo electrónico debe tener un formato válido.',
        ];
    }
}
