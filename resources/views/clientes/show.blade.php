@extends('layouts.app')

@section('title', 'Detalle del Cliente')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-secondary mb-0 fw-bold">Detalle del Cliente</h2>
        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Volver a la lista
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light border-bottom-0 pt-4 pb-0 px-4">
            <h4 class="text-primary mb-0">
                <i class="fas fa-user-circle me-2"></i>
                {{ $cliente->nombre }}
            </h4>
            <p class="text-muted small mt-1">
                Registrado el: {{ $cliente->created_at ? $cliente->created_at->format('d/m/Y g:i A') : 'N/A' }}
            </p>
        </div>

        <div class="card-body px-4 pb-4">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <h6 class="text-uppercase text-muted fw-bold small border-bottom pb-2">Información Fiscal</h6>

                    <p class="mb-1"><strong>Tipo de Cliente:</strong>
                        @php
                            $tipos = [1 => 'Consumidor Final', 2 => 'Crédito Fiscal', 3 => 'Extranjero', 4 => 'Proveedor'];
                        @endphp
                        {{ $tipos[$cliente->tipo_cliente] ?? 'Desconocido' }}
                    </p>

                    <p class="mb-1">
                        <strong>Documento ({{ $cliente->tipoDocumento->tipo_documento ?? 'N/A' }}):</strong>
                        {{ $cliente->dui_nit }}
                    </p>

                    @if($cliente->nrc)
                        <p class="mb-1"><strong>NRC:</strong> {{ $cliente->nrc }}</p>
                    @endif

                    @if($cliente->tipoContribuyente)
                        <p class="mb-1"><strong>Contribuyente:</strong> {{ $cliente->tipoContribuyente->tipo_contribuyente }}</p>
                    @endif

                    @if($cliente->actividadEconomica)
                        <p class="mb-1"><strong>Giro:</strong> {{ $cliente->actividadEconomica->actividad_economica }}</p>
                    @endif
                </div>

                <div class="col-md-6 mb-3">
                    <h6 class="text-uppercase text-muted fw-bold small border-bottom pb-2">Contacto y Ubicación</h6>

                    <p class="mb-1"><strong>Teléfono:</strong> {{ $cliente->telefono ?: 'No registrado' }}</p>
                    <p class="mb-1"><strong>Correo:</strong> {{ $cliente->correo ?: 'No registrado' }}</p>

                    @if($cliente->departamento)
                        <p class="mb-1">
                            <strong>Ubicación:</strong>
                            {{ $cliente->municipio->municipio ?? '' }},
                            {{ $cliente->departamento->departamento }}
                        </p>
                    @endif

                    <p class="mb-1"><strong>Dirección:</strong> {{ $cliente->direccion ?: 'No registrada' }}</p>

                    {{-- Mostrar país solo si el tipo de cliente es Extranjero (tipo_cliente = 3) --}}
                    @if($cliente->tipo_cliente == 3)
                        <p class="mb-1"><strong>País:</strong> {{ $cliente->fk_id_pais ?? 'No especificado' }}</p>
                    @endif
                </div>
            </div>

            <div class="mt-4 text-end">
                <a href="{{ route('clientes.edit', $cliente->id_catalogo_cliente) }}" class="btn btn-primary shadow-sm">
                    <i class="fas fa-edit me-1"></i> Editar Cliente
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
