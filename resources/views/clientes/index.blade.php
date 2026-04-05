@extends('layouts.app')

@section('title', 'Listado de Clientes')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-secondary mb-0">Clientes</h2>
        <a href="#" id="btnNuevoCliente" class="btn btn-primary">+ Nuevo Cliente</a>
    </div>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center mb-2">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Por favor, corrige los siguientes errores:</strong>
            </div>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <x-form-cliente
        :departamentos="$departamentos"
        :municipios="$municipios"
        :tiposDocumento="$tiposDocumento"
        :tiposContribuyente="$tiposContribuyente"
        :actividades="$actividades"
        :clienteEdit="$cliente_edit ?? null"
    />

    <x-table-clientes :clientes="$clientes" :buscar="$buscar ?? ''" />
@endsection

@push('scripts')
<script src="{{ asset('js/clientes.js') }}"></script>
@endpush
