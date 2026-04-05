<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Municipio;
use Illuminate\Http\Request;

class MunicipioController extends Controller
{
    public function getMunicipiosPorDepartamento($idDepartamento)
    {
         $municipios = Municipio::where('cod_mh_departamento', $idDepartamento)
        ->orderBy('municipio', 'asc')
        ->get(['id_municipio', 'municipio']);

        return response()->json($municipios);
    }
}
