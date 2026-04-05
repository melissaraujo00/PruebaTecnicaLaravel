@extends('layouts.app')

@section('title', 'Listado de Clientes')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-secondary mb-0">Clientes</h2>
        <a href="#" id="btnNuevoCliente" class="btn btn-primary">+ Nuevo Cliente</a>
    </div>

    <x-form-cliente
        :departamentos="$departamentos"
        :municipios="$municipios"
        :tiposDocumento="$tiposDocumento"
        :tiposContribuyente="$tiposContribuyente"
        :actividades="$actividades"
        :clienteEdit="$cliente_edit ?? null"
    />

    <x-table-clientes :clientes="$clientes" />
@endsection

@push('scripts')
<script src="{{ asset('js/clientes.js') }}"></script>
@endpush
