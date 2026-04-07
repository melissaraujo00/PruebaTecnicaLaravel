<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\ActividadEconomica;
use App\Models\Cliente;
use App\Models\Departamento;
use App\Models\Municipio;
use App\Models\TipoContribuyente;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;


class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
    $perPage = $request->input('per_page', 10);

    $clientes = Cliente::with(['departamento', 'municipio', 'tipoDocumento', 'tipoContribuyente'])
        ->when($buscar, function ($query, $buscar) {
            return $query->where('nombre', 'LIKE', "%{$buscar}%")
                         ->orWhere('dui_nit', 'LIKE', "%{$buscar}%");
        })
        ->paginate($perPage)
        ->appends(['buscar' => $buscar, 'per_page' => $perPage]);

        $departamentos = Departamento::where('estado', '1')->orderBy('departamento')->get();
        $municipios = Municipio::orderBy('municipio')->get();
        $tiposDocumento = TipoDocumento::where('estado', '1')->get();
        $tiposContribuyente = TipoContribuyente::where('estado', '1')->get();
        $actividades = ActividadEconomica::where('estado', '1')->orderBy('actividad_economica')->get();

        return view('clientes.index', compact(
            'clientes',
            'departamentos',
            'municipios',
            'tiposDocumento',
            'tiposContribuyente',
            'actividades'
        ));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('clientes.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClienteRequest $request)
    {
        $datosValidados = $request->validated();

        Cliente::create($datosValidados);

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        $cliente->load(['departamento', 'municipio', 'tipoDocumento', 'tipoContribuyente', 'actividadEconomica']);

        return view('clientes.show', compact('cliente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(Cliente $cliente)
    {
        $clientes = Cliente::with(['departamento', 'municipio', 'tipoDocumento', 'tipoContribuyente'])
            ->paginate(10);

        $departamentos = Departamento::where('estado', '1')->orderBy('departamento')->get();
        $municipios = Municipio::orderBy('municipio')->get();
        $tiposDocumento = TipoDocumento::where('estado', '1')->get();
        $tiposContribuyente = TipoContribuyente::where('estado', '1')->get();
        $actividades = ActividadEconomica::where('estado', '1')->orderBy('actividad_economica')->get();

        $cliente_edit = $cliente;

        return view('clientes.index', compact(
            'clientes',
            'departamentos',
            'municipios',
            'tiposDocumento',
            'tiposContribuyente',
            'actividades',
            'cliente_edit'
        ));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $datosValidados = $request->validated();

        $cliente->update($datosValidados);

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
         $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}
