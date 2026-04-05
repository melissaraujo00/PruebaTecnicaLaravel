@props([
    'departamentos',
    'municipios',
    'tiposDocumento',
    'tiposContribuyente',
    'actividades',
    'clienteEdit' => null
])

@php
    $isEdit = !is_null($clienteEdit);
    $actionUrl = $isEdit ? route('clientes.update', $clienteEdit->id_catalogo_cliente) : route('clientes.store');
@endphp

<div class="bg-white p-4 shadow-sm mb-4 {{ $isEdit ? '' : 'd-none' }}" id="contenedorFormulario">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 text-secondary">{{ $isEdit ? 'Editar Cliente' : 'Registrar Cliente' }}</h5>
        @if($isEdit)
            <a href="{{ route('clientes.index') }}" class="btn-close" aria-label="Cerrar"></a>
        @else
            <button type="button" class="btn-close" id="btnCerrarFormulario" aria-label="Cerrar"></button>
        @endif
    </div>

    <form action="{{ $actionUrl }}" method="POST" id="formCrearCliente">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="row mb-4 border-bottom pb-3">
            <div class="col-md-12">
                <label class="form-label fw-bold">Tipo de cliente <span class="text-danger">*</span></label>
                <select name="tipo_cliente" id="tipo_cliente" class="form-select" required>
                    <option value="" {{ !$isEdit ? 'selected' : '' }} disabled>Seleccione una opción...</option>
                    <option value="1" {{ ($isEdit && $clienteEdit->tipo_cliente == 1) ? 'selected' : '' }}>Consumidor final</option>
                    <option value="2" {{ ($isEdit && $clienteEdit->tipo_cliente == 2) ? 'selected' : '' }}>Empresa / Crédito fiscal</option>
                    <option value="3" {{ ($isEdit && $clienteEdit->tipo_cliente == 3) ? 'selected' : '' }}>Extranjero</option>
                    <option value="4" {{ ($isEdit && $clienteEdit->tipo_cliente == 4) ? 'selected' : '' }}>Proveedor</option>
                </select>
            </div>
        </div>

        <div id="camposRestantes" class="{{ $isEdit ? '' : 'd-none' }}">
            <div class="row">

                <div class="col-md-4 mb-3 campo-dinamico" id="col_documento">
                    <label class="form-label">Tipo de Documento</label>
                    <select name="cod_tipo_documento" id="cod_tipo_documento" class="form-select input-dinamico">
                        <option value="" disabled {{ !$isEdit ? 'selected' : '' }}>Seleccione...</option>
                        @foreach($tiposDocumento as $td)
                            <option value="{{ $td->id_tipo_documento }}" {{ ($isEdit && $clienteEdit->cod_tipo_documento == $td->id_tipo_documento) ? 'selected' : '' }}>
                                {{ $td->tipo_documento }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-3 campo-dinamico" id="col_num_documento">
                    <label class="form-label">DUI / NIT</label>
                    <input type="text" name="dui_nit" id="dui_nit" class="form-control input-dinamico" value="{{ $isEdit ? $clienteEdit->dui_nit : '' }}">
                </div>

                <div class="col-md-4 mb-3 campo-dinamico" id="col_nrc">
                    <label class="form-label">NRC</label>
                    <input type="text" name="nrc" id="nrc" class="form-control input-dinamico" value="{{ $isEdit ? $clienteEdit->nrc : '' }}">
                </div>

                <div class="col-md-6 mb-3 campo-dinamico" id="col_nombre">
                    <label class="form-label">Nombre / Razón Social</label>
                    <input type="text" name="nombre" id="nombre" class="form-control input-dinamico" value="{{ old('nombre', $isEdit ? $clienteEdit->nombre : '') }}">
                </div>

                <div class="col-md-6 mb-3 campo-dinamico" id="col_nombre_comercial">
                    <label class="form-label">Nombre Comercial</label>
                    <input type="text" name="nombre_comercial" id="nombre_comercial" class="form-control input-dinamico" value="{{ $isEdit ? $clienteEdit->nombre_comercial : '' }}">
                </div>

                <div class="col-md-4 mb-3 campo-dinamico" id="col_telefono">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" id="telefono" class="form-control input-dinamico" value="{{ $isEdit ? $clienteEdit->telefono : '' }}">
                </div>

                <div class="col-md-4 mb-3 campo-dinamico" id="col_correo">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="correo" id="correo" class="form-control input-dinamico" value="{{ $isEdit ? $clienteEdit->correo : '' }}">
                </div>

                <div class="col-md-4 mb-3 campo-dinamico" id="col_pais">
                    <label class="form-label">País</label>
                    <input type="text" name="fk_id_pais" id="fk_id_pais" class="form-control input-dinamico" value="{{ $isEdit ? $clienteEdit->fk_id_pais : '' }}">
                </div>

                <div class="col-md-4 mb-3 campo-dinamico" id="col_giro">
                    <label class="form-label">Giro / Actividad Económica</label>
                    <select name="cod_actividad_economica" id="cod_actividad_economica" class="form-select input-dinamico">
                        <option value="">Seleccione...</option>
                        @foreach($actividades as $act)
                            <option value="{{ $act->id_actividad_economica }}" {{ ($isEdit && $clienteEdit->cod_actividad_economica == $act->id_actividad_economica) ? 'selected' : '' }}>
                                {{ $act->actividad_economica }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-3 campo-dinamico" id="col_tipo_contribuyente">
                    <label class="form-label">Tipo de Contribuyente</label>
                    <select name="fk_id_tipo_contribuyente" id="fk_id_tipo_contribuyente" class="form-select input-dinamico">
                        <option value="">Seleccione...</option>
                        @foreach($tiposContribuyente as $tc)
                            <option value="{{ $tc->id_tipo_contribuyente }}" {{ ($isEdit && $clienteEdit->fk_id_tipo_contribuyente == $tc->id_tipo_contribuyente) ? 'selected' : '' }}>
                                {{ $tc->tipo_contribuyente }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-3 campo-dinamico" id="col_tipo_persona">
                    <label class="form-label">Tipo de Persona</label>
                    <select name="tipo_persona" id="tipo_persona" class="form-select input-dinamico">
                        <option value="">Seleccione...</option>
                        <option value="1" {{ ($isEdit && $clienteEdit->tipo_persona == 1) ? 'selected' : '' }}>Natural</option>
                        <option value="2" {{ ($isEdit && $clienteEdit->tipo_persona == 2) ? 'selected' : '' }}>Jurídica</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3 campo-dinamico" id="col_departamento">
                    <label class="form-label">Departamento</label>
                    <select name="cod_departamento" id="cod_departamento" class="form-select input-dinamico">
                        <option value="">Seleccione...</option>
                        @foreach($departamentos as $depto)
                            <option value="{{ $depto->id_departamento }}" {{ ($isEdit && $clienteEdit->cod_departamento == $depto->id_departamento) ? 'selected' : '' }}>
                                {{ $depto->departamento }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-3 campo-dinamico" id="col_municipio">
                    <label class="form-label">Municipio</label>
                    <select name="cod_municipio" id="cod_municipio" class="form-select input-dinamico" {{ !$isEdit ? 'disabled' : '' }}>
                        <option value="">Seleccione...</option>
                        @if($isEdit && $clienteEdit->cod_municipio)
                            <option value="{{ $clienteEdit->cod_municipio }}" selected>
                                {{ $clienteEdit->municipio->municipio ?? 'Seleccionado' }}
                            </option>
                        @endif
                    </select>
                </div>

                <div class="col-md-4 mb-3 campo-dinamico" id="col_ciudad">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" id="ciudad" class="form-control input-dinamico" value="{{ $isEdit ? $clienteEdit->ciudad : '' }}">
                </div>

                <div class="col-md-12 mb-3 campo-dinamico" id="col_direccion">
                    <label class="form-label">Dirección Completa</label>
                    <input type="text" name="direccion" id="direccion" class="form-control input-dinamico" value="{{ $isEdit ? $clienteEdit->direccion : '' }}">
                </div>

                <div class="col-md-12 mb-3 campo-dinamico" id="col_descripcion">
                    <label class="form-label">Descripción Adicional</label>
                    <textarea name="descripcion_adicional" id="descripcion_adicional" class="form-control input-dinamico" rows="2">{{ $isEdit ? $clienteEdit->descripcion_adicional : '' }}</textarea>
                </div>

            </div>
        </div>

        <div class="text-end border-top pt-3 mt-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-2"></i> {{ $isEdit ? 'Actualizar' : 'Guardar' }}
            </button>
        </div>
    </form>
</div>
