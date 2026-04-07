@props(['clientes'])

<div class="bg-white p-4 shadow-sm mb-4">
    <div class="d-flex justify-content-between mb-3 text-muted align-items-center" style="font-size: 0.9rem;">
        <div>
            Mostrar
            <select id="perPage" class="form-select form-select-sm d-inline-block mx-1 w-auto border-light shadow-sm">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
            </select>
            registros
        </div>
        <div>
            <form action="{{ route('clientes.index') }}" method="GET" class="d-inline">
                <input type="text" name="buscar" class="form-control form-control-sm d-inline-block ml-2 w-auto border-light shadow-sm"
                       placeholder="Buscar..." value="{{ request('buscar') }}">
                <button type="submit" class="btn btn-sm btn-outline-secondary ms-1">Buscar</button>
                @if(request('buscar'))
                    <a href="{{ route('clientes.index') }}" class="btn btn-sm btn-link text-decoration-none">Limpiar</a>
                @endif
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table custom-data-table w-100">
            <thead>
                <tr>
                    <th>Razón Social <span class="sort-icon">&#8693;</span></th>
                    <th>Nombre Comercial <span class="sort-icon">&#8693;</span></th>
                    <th>Dirección <span class="sort-icon">&#8693;</span></th>
                    <th>N° Documento <span class="sort-icon">&#8693;</span></th>
                    <th>NRC <span class="sort-icon">&#8693;</span></th>
                    <th>Correo <span class="sort-icon">&#8693;</span></th>
                    <th class="text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
            @forelse($clientes as $index => $c)
                <tr class="{{ $index % 2 != 0 ? 'striped-row' : '' }}">
                    <td class="font-weight-medium text-dark">{{ $c->nombre }}</td>
                    <td>{{ $c->nombre_comercial ?? '' }}</td>
                    <td>{{ $c->direccion ?? '' }}</td>
                    <td>{{ $c->dui_nit }}</td>
                    <td>{{ $c->nrc ?? 'N/A' }}</td>
                    <td>{{ $c->correo ?? '' }}</td>
                    <td class="text-center">
                        <a href="{{ route('clientes.show', $c->id_catalogo_cliente) }}" class="text-info text-decoration-none me-2" title="Ver Detalles">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('clientes.edit', $c->id_catalogo_cliente) }}" class="text-primary text-decoration-none me-2" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('clientes.destroy', $c->id_catalogo_cliente) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este cliente?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link text-danger p-0 m-0 text-decoration-none" title="Eliminar">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-3">No se encontraron clientes</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end mt-3">
        {{ $clientes->appends(request()->query())->links() }}
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('perPage')?.addEventListener('change', function() {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', this.value);
        window.location.href = url.toString();
    });
</script>
@endpush
